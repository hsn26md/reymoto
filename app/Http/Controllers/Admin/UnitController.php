<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $allUnits = Motorcycle::all();
        $counts = [
            'semua' => $allUnits->count(),
            'tersedia' => $allUnits->where('status', 'tersedia')->count(),
            'dibooking' => $allUnits->where('status', 'dibooking')->count(),
            'terjual' => $allUnits->where('status', 'terjual')->count(),
        ];

        $totalAssetValue = $allUnits->whereIn('status', ['tersedia', 'dibooking'])->sum('sell_price');
        $avgOdometer = $allUnits->count() ? (int) round($allUnits->avg('odometer')) : 0;
        $avgMargin = $allUnits->count() ? round($allUnits->avg(fn ($u) => $u->margin_percent), 1) : 0;

        $query = Motorcycle::query();
        $status = $request->query('status', 'semua');
        if (in_array($status, ['tersedia', 'dibooking', 'terjual'], true)) {
            $query->where('status', $status);
        }

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('plate_number', 'like', "%{$search}%");
            });
        }

        $units = $query->orderBy('id', 'asc')->get();
        $selectedUnit = null;
        if ($request->filled('edit')) {
            $selectedUnit = Motorcycle::find($request->query('edit'));
        }

        return view('admin.units.index', compact(
            'units',
            'counts',
            'status',
            'search',
            'totalAssetValue',
            'avgOdometer',
            'avgMargin',
            'selectedUnit'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'in:Honda,Yamaha,Kawasaki,Suzuki'],
            'year' => ['required', 'integer', 'min:2005', 'max:2030'],
            'odometer' => ['required', 'integer', 'min:0'],
            'color' => ['required', 'string', 'max:80'],
            'transmission' => ['required', 'string', 'max:60'],
            'engine_cc' => ['required', 'string', 'max:80'],
            'tax_status' => ['required', 'string', 'max:100'],
            'plate_region' => ['required', 'string', 'max:100'],
            'buy_price' => ['required', 'integer', 'min:0'],
            'sell_price' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:tersedia,dibooking,terjual'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $slug = Str::slug($validated['name']);
        $baseSlug = $slug;
        $i = 1;
        while (Motorcycle::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . (++$i);
        }

        $sku = 'REY-' . $validated['year'] . '-' . strtoupper(substr($validated['brand'], 0, 3)) . '-' . str_pad((string) (Motorcycle::count() + 1), 3, '0', STR_PAD_LEFT);
        while (Motorcycle::where('sku', $sku)->exists()) {
            $sku = 'REY-' . $validated['year'] . '-' . strtoupper(Str::random(3)) . '-' . rand(100, 999);
        }

        $imagePath = match ($validated['brand']) {
            'Yamaha' => 'images/reymoto/nmax-155.png',
            default => 'images/reymoto/vario-160.png',
        };

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = $slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/reymoto'), $filename);
            $imagePath = 'images/reymoto/' . $filename;
        }

        Motorcycle::create([
            'sku' => $sku,
            'slug' => $slug,
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'year' => $validated['year'],
            'odometer' => $validated['odometer'],
            'transmission' => $validated['transmission'],
            'transmission_short' => str_contains(strtolower($validated['transmission']), 'manual') ? 'Manual' : 'Matic',
            'engine_cc' => $validated['engine_cc'],
            'engine_cc_short' => preg_replace('/^(\d+).*$/', '$1 cc', $validated['engine_cc']),
            'color' => $validated['color'],
            'plate_region' => $validated['plate_region'],
            'tax_status' => $validated['tax_status'],
            'buy_price' => $validated['buy_price'],
            'sell_price' => $validated['sell_price'],
            'status' => $validated['status'],
            'stock' => $validated['status'] === 'terjual' ? 0 : $validated['stock'],
            'description' => $validated['description'] ?? 'Unit pilihan showroom Reymoto telah lolos inspeksi 160 titik.',
            'main_image' => $imagePath,
            'gallery_images' => [$imagePath, 'images/reymoto/vario-g3.png', 'images/reymoto/vario-g4.png'],
            'stnk_image' => 'images/reymoto/stnk-sample.png',
            'bpkb_image' => 'images/reymoto/bpkb-sample.png',
            'sold_at' => $validated['status'] === 'terjual' ? now() : null,
        ]);

        return redirect()->route('admin.units.index')
            ->with('success', 'Unit baru berhasil ditambahkan dan langsung tampil di katalog publik Reymoto.');
    }

    public function update(Request $request, Motorcycle $unit)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'in:Honda,Yamaha,Kawasaki,Suzuki'],
            'year' => ['required', 'integer', 'min:2005', 'max:2030'],
            'odometer' => ['required', 'integer', 'min:0'],
            'color' => ['required', 'string', 'max:80'],
            'transmission' => ['required', 'string', 'max:60'],
            'engine_cc' => ['required', 'string', 'max:80'],
            'tax_status' => ['required', 'string', 'max:100'],
            'plate_region' => ['required', 'string', 'max:100'],
            'buy_price' => ['required', 'integer', 'min:0'],
            'sell_price' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:tersedia,dibooking,terjual'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = [
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'year' => $validated['year'],
            'odometer' => $validated['odometer'],
            'color' => $validated['color'],
            'transmission' => $validated['transmission'],
            'transmission_short' => str_contains(strtolower($validated['transmission']), 'manual') ? 'Manual' : 'Matic',
            'engine_cc' => $validated['engine_cc'],
            'tax_status' => $validated['tax_status'],
            'plate_region' => $validated['plate_region'],
            'buy_price' => $validated['buy_price'],
            'sell_price' => $validated['sell_price'],
            'status' => $validated['status'],
            'stock' => $validated['status'] === 'terjual' ? 0 : $validated['stock'],
            'sold_at' => $validated['status'] === 'terjual' ? ($unit->sold_at ?? now()) : null,
        ];

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = $unit->slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/reymoto'), $filename);
            $data['main_image'] = 'images/reymoto/' . $filename;
        }

        $unit->update($data);

        return redirect()->route('admin.units.index')
            ->with('success', 'Harga dan data unit diperbarui — langsung tampil otomatis pada etalase katalog publik Reymoto.');
    }

    public function destroy(Motorcycle $unit)
    {
        $unit->delete();

        return redirect()->route('admin.units.index')
            ->with('success', 'Unit motor berhasil dihapus dari inventaris.');
    }
}
