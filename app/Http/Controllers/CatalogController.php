<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Motorcycle::query();

        $brand = $request->query('brand', 'Semua');
        if ($brand && $brand !== 'Semua') {
            $query->where('brand', $brand);
        }

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('engine_cc_short', 'like', "%{$search}%")
                    ->orWhere('year', 'like', "%{$search}%");
            });
        }

        $sort = $request->query('sort', 'terbaru');
        match ($sort) {
            'harga_terendah' => $query->orderBy('sell_price', 'asc'),
            'harga_tertinggi' => $query->orderBy('sell_price', 'desc'),
            'tahun_terbaru' => $query->orderBy('year', 'desc'),
            'km_terendah' => $query->orderBy('odometer', 'asc'),
            default => $query->orderByRaw("CASE status WHEN 'tersedia' THEN 1 WHEN 'dibooking' THEN 2 ELSE 3 END")->orderBy('id', 'asc'),
        };

        $motorcycles = $query->get();
        $brands = ['Semua', 'Honda', 'Yamaha', 'Kawasaki', 'Suzuki'];
        $featuredUnit = Motorcycle::where('slug', 'honda-vario-160-cbs-active-2023')->first() ?? $motorcycles->first();

        return view('pages.home', compact('motorcycles', 'brands', 'brand', 'search', 'sort', 'featuredUnit'));
    }

    public function show(string $slug)
    {
        $motorcycle = Motorcycle::where('slug', $slug)->firstOrFail();

        $similarUnits = Motorcycle::where('id', '!=', $motorcycle->id)
            ->where('status', 'tersedia')
            ->orderByRaw("CASE WHEN brand = ? THEN 0 ELSE 1 END", [$motorcycle->brand])
            ->take(3)
            ->get();

        return view('pages.detail', compact('motorcycle', 'similarUnits'));
    }
}
