@extends('layouts.admin')

@section('title', 'Kelola Data Unit & Stok — Reymoto Admin')

@section('content')
<div class="flex items-start justify-between gap-4 mb-6" style="flex-wrap: wrap;">
    <div>
        <div class="eyebrow" style="margin-bottom: 4px;">INVENTARISASI &bull; READY STOCK SHOWROOM</div>
        <h1 style="font-size: 28px; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 4px;">Kelola Data Unit &amp; Stok</h1>
        <p class="text-muted" style="margin: 0; font-size: 13.5px;">Manajemen inventaris showroom, dokumen legalitas, dan status ketersediaan motor.</p>
    </div>

    <div class="card flex items-center gap-3" style="padding: 12px 18px;">
        <span style="width: 34px; height: 34px; border-radius: 8px; background: var(--surface-subtle); display: inline-flex; align-items: center; justify-content: center;">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
        </span>
        <div>
            <div class="text-muted" style="font-size: 11px;">Total Nilai Aset</div>
            <strong style="font-size: 18px; letter-spacing: -0.02em;">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<!-- Toolbar -->
<form method="GET" action="{{ route('admin.units.index') }}" class="flex items-center justify-between gap-3 mb-4" style="flex-wrap: wrap;">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="text" name="q" value="{{ $search }}" class="input-search" style="flex: 1; min-width: 240px; max-width: 380px;" placeholder="Cari unit motor (contoh: Vario 160)...">

    <div class="flex items-center gap-3" style="flex-wrap: wrap;">
        <div class="seg-tabs">
            <a href="{{ route('admin.units.index', ['status' => 'semua', 'q' => $search]) }}" class="seg-tab {{ $status === 'semua' ? 'active' : '' }}">
                @if($status === 'semua')<span class="dot dot-red" style="width: 6px; height: 6px;"></span>@endif
                Semua ({{ $counts['semua'] }})
            </a>
            <a href="{{ route('admin.units.index', ['status' => 'tersedia', 'q' => $search]) }}" class="seg-tab {{ $status === 'tersedia' ? 'active' : '' }}">
                Tersedia ({{ $counts['tersedia'] }})
            </a>
            <a href="{{ route('admin.units.index', ['status' => 'dibooking', 'q' => $search]) }}" class="seg-tab {{ $status === 'dibooking' ? 'active' : '' }}">
                Dibooking ({{ $counts['dibooking'] }})
            </a>
            <a href="{{ route('admin.units.index', ['status' => 'terjual', 'q' => $search]) }}" class="seg-tab {{ $status === 'terjual' ? 'active' : '' }}">
                Terjual ({{ $counts['terjual'] }})
            </a>
        </div>

        <button type="button" class="btn btn-dark" onclick="openAddUnitModal()">+ Tambah Unit</button>
    </div>
</form>

<div class="admin-units-grid {{ $selectedUnit ? 'has-drawer' : '' }}">
    <!-- Left Table + Metrics -->
    <div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Unit &amp; Detail</th>
                        <th>Tahun</th>
                        <th>Harga Jual</th>
                        <th>Status</th>
                        <th>Stok</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $u)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $u->image_url }}" alt="{{ $u->name }}" style="width: 58px; height: 40px; border-radius: 7px; object-fit: cover; flex-shrink: 0; background: var(--surface-strong);">
                                    <div>
                                        <strong style="display: block; font-size: 13.5px;">{{ $u->name }}</strong>
                                        <span class="text-muted" style="font-size: 11.5px;">{{ $u->plate_number ?? 'Plat B' }} &bull; {{ $u->formatted_odometer }} &bull; {{ $u->transmission_short }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $u->year }}</td>
                            <td><strong>{{ $u->formatted_price }}</strong></td>
                            <td><span class="status-badge status-{{ $u->status }}" style="text-transform: none;">{{ ucfirst($u->status) }}</span></td>
                            <td>{{ $u->stock }} Unit</td>
                            <td style="text-align: right;">
                                <div class="flex items-center justify-center gap-2" style="justify-content: flex-end;">
                                    <a href="{{ route('admin.units.index', ['status' => $status, 'q' => $search, 'edit' => $u->id]) }}" class="btn btn-subtle btn-sm">Ubah</a>
                                    <form action="{{ route('admin.units.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus unit {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 36px;" class="text-muted">Belum ada data unit motor yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between" style="padding: 12px 16px; border-top: 1px solid var(--surface-subtle); font-size: 12px; color: var(--text-muted);">
                <span>Menampilkan {{ $units->count() }} dari {{ $counts['semua'] }} total unit motor</span>
                <span class="pill-badge" style="padding: 3px 9px; font-size: 11px;">1</span>
            </div>
        </div>

        <!-- Bottom 3 Metrics -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 18px;">
            <div class="card" style="padding: 18px 20px;">
                <div class="text-muted" style="font-size: 12px;">Rata-rata Odometer</div>
                <div style="font-size: 22px; font-weight: 700; margin: 4px 0;">{{ number_format($avgOdometer, 0, ',', '.') }} km</div>
                <div class="text-green fw-600" style="font-size: 11.5px;">Rentang Rendah / Prima</div>
            </div>
            <div class="card" style="padding: 18px 20px;">
                <div class="text-muted" style="font-size: 12px;">Legalitas STNK/BPKB</div>
                <div style="font-size: 22px; font-weight: 700; margin: 4px 0;">100% Valid</div>
                <div class="text-muted" style="font-size: 11.5px;">Inspeksi Samsat Lolos</div>
            </div>
            <div class="card" style="padding: 18px 20px;">
                <div class="text-muted" style="font-size: 12px;">Rasio Margin Kotor</div>
                <div style="font-size: 22px; font-weight: 700; margin: 4px 0;">{{ $avgMargin }}%</div>
                <div class="text-muted" style="font-size: 11.5px;">Sesuai Target Showroom</div>
            </div>
        </div>
    </div>

    <!-- Right Slide-in Edit Drawer (Figma node 46:3833) -->
    @if($selectedUnit)
        <aside class="drawer-panel">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <strong style="font-size: 17px;">Ubah Data Unit</strong>
                    <div class="text-muted" style="font-size: 11px;">ID SKU: {{ $selectedUnit->sku }}</div>
                </div>
                <a href="{{ route('admin.units.index', ['status' => $status, 'q' => $search]) }}" class="modal-close" style="position: static;">&times;</a>
            </div>

            <form action="{{ route('admin.units.update', $selectedUnit) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Unit Motor</label>
                    <input type="text" name="name" value="{{ $selectedUnit->name }}" class="form-control form-input-muted" required>
                </div>

                <div class="spec-grid-2">
                    <div class="form-group">
                        <label class="form-label">Merek</label>
                        <select name="brand" class="form-control form-input-muted">
                            @foreach(['Honda','Yamaha','Kawasaki','Suzuki'] as $b)
                                <option value="{{ $b }}" {{ $selectedUnit->brand === $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun Perakitan</label>
                        <input type="number" name="year" value="{{ $selectedUnit->year }}" class="form-control form-input-muted" required>
                    </div>
                </div>

                <div class="spec-grid-2">
                    <div class="form-group">
                        <label class="form-label">Odometer (KM)</label>
                        <input type="number" name="odometer" value="{{ $selectedUnit->odometer }}" class="form-control form-input-muted" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Warna Bodi</label>
                        <input type="text" name="color" value="{{ $selectedUnit->color }}" class="form-control form-input-muted" required>
                    </div>
                </div>

                <div class="spec-grid-2">
                    <div class="form-group">
                        <label class="form-label">Transmisi</label>
                        <input type="text" name="transmission" value="{{ $selectedUnit->transmission }}" class="form-control form-input-muted" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kapasitas Mesin</label>
                        <input type="text" name="engine_cc" value="{{ $selectedUnit->engine_cc }}" class="form-control form-input-muted" required>
                    </div>
                </div>

                <div class="spec-grid-2">
                    <div class="form-group">
                        <label class="form-label">Pajak STNK</label>
                        <input type="text" name="tax_status" value="{{ $selectedUnit->tax_status }}" class="form-control form-input-muted" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Wilayah Plat Nomor</label>
                        <input type="text" name="plate_region" value="{{ $selectedUnit->plate_region }}" class="form-control form-input-muted" required>
                    </div>
                </div>

                <div style="background: var(--surface-subtle); border-radius: 10px; padding: 14px; margin-bottom: 14px;">
                    <div class="flex items-center justify-between mb-2">
                        <strong style="font-size: 12px;">Data Finansial &amp; Margin</strong>
                        <span class="text-muted" style="font-size: 10.5px;">Hanya terlihat admin</span>
                    </div>
                    <div class="spec-grid-2">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px;">Harga Beli / Modal (Rp)</label>
                            <input type="number" name="buy_price" value="{{ $selectedUnit->buy_price }}" class="form-control" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px;">Harga Jual Publik (Rp)</label>
                            <input type="number" name="sell_price" value="{{ $selectedUnit->sell_price }}" class="form-control" style="border-color: var(--red);" required>
                        </div>
                    </div>
                </div>

                <div class="spec-grid-2">
                    <div class="form-group">
                        <label class="form-label">Status Ketersediaan</label>
                        <select name="status" class="form-control form-input-muted">
                            <option value="tersedia" {{ $selectedUnit->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="dibooking" {{ $selectedUnit->status === 'dibooking' ? 'selected' : '' }}>Dibooking</option>
                            <option value="terjual" {{ $selectedUnit->status === 'terjual' ? 'selected' : '' }}>Terjual</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stok Unit Fisik</label>
                        <input type="number" name="stock" value="{{ $selectedUnit->stock }}" min="0" class="form-control form-input-muted" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <span>Ganti Foto Utama</span>
                        <span class="text-muted" style="font-size: 11px; font-weight: 400;">Opsional (Maks. 4MB)</span>
                    </label>
                    <input type="file" name="image_file" accept="image/*" class="form-control form-input-muted" style="font-size: 12px;">
                </div>

                <div class="flex gap-2 mt-4">
                    <a href="{{ route('admin.units.index', ['status' => $status, 'q' => $search]) }}" class="btn btn-white" style="flex: 1;">Batal</a>
                    <button type="submit" class="btn btn-dark" style="flex: 1.5;">Simpan Perubahan</button>
                </div>
            </form>
        </aside>
    @endif
</div>

<!-- Add Unit Modal -->
<div id="addUnitModal" class="modal-backdrop" onclick="if(event.target===this) closeAddUnitModal()">
    <div class="modal-box" style="max-width: 560px;">
        <button type="button" class="modal-close" onclick="closeAddUnitModal()">&times;</button>
        <h2 style="margin: 0 0 4px; font-size: 20px; font-weight: 700;">Tambah Unit Motor Baru</h2>
        <p class="text-muted" style="margin: 0 0 18px; font-size: 13px;">Data unit akan langsung tampil di katalog publik Reymoto.</p>

        <form action="{{ route('admin.units.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Unit Motor</label>
                <input type="text" name="name" class="form-control form-input-muted" placeholder="Contoh: Honda Vario 160 ABS 2024" required>
            </div>
            <div class="spec-grid-2">
                <div class="form-group">
                    <label class="form-label">Merek</label>
                    <select name="brand" class="form-control form-input-muted">
                        <option value="Honda">Honda</option>
                        <option value="Yamaha">Yamaha</option>
                        <option value="Kawasaki">Kawasaki</option>
                        <option value="Suzuki">Suzuki</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Perakitan</label>
                    <input type="number" name="year" value="2024" class="form-control form-input-muted" required>
                </div>
            </div>
            <div class="spec-grid-2">
                <div class="form-group">
                    <label class="form-label">Odometer (KM)</label>
                    <input type="number" name="odometer" value="5000" class="form-control form-input-muted" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Warna Bodi</label>
                    <input type="text" name="color" value="Matte Black" class="form-control form-input-muted" required>
                </div>
            </div>
            <div class="spec-grid-2">
                <div class="form-group">
                    <label class="form-label">Transmisi</label>
                    <input type="text" name="transmission" value="Otomatis / CVT" class="form-control form-input-muted" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kapasitas Mesin</label>
                    <input type="text" name="engine_cc" value="160 cc" class="form-control form-input-muted" required>
                </div>
            </div>
            <div class="spec-grid-2">
                <div class="form-group">
                    <label class="form-label">Pajak STNK</label>
                    <input type="text" name="tax_status" value="Aktif s/d 2027" class="form-control form-input-muted" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Wilayah Plat</label>
                    <input type="text" name="plate_region" value="B (DKI Jakarta Selatan)" class="form-control form-input-muted" required>
                </div>
            </div>
            <div class="spec-grid-2">
                <div class="form-group">
                    <label class="form-label">Harga Beli / Modal (Rp)</label>
                    <input type="number" name="buy_price" value="20000000" class="form-control form-input-muted" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Jual Publik (Rp)</label>
                    <input type="number" name="sell_price" value="23500000" class="form-control form-input-muted" required>
                </div>
            </div>
            <div class="spec-grid-2">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control form-input-muted">
                        <option value="tersedia">Tersedia</option>
                        <option value="dibooking">Dibooking</option>
                        <option value="terjual">Terjual</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" value="1" min="0" class="form-control form-input-muted" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Foto Unit (Opsional)</label>
                <input type="file" name="image_file" accept="image/*" class="form-control form-input-muted">
            </div>
            <div class="flex gap-2 mt-4">
                <button type="button" class="btn btn-white" style="flex: 1;" onclick="closeAddUnitModal()">Batal</button>
                <button type="submit" class="btn btn-dark" style="flex: 1.5;">Simpan Unit Baru</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddUnitModal() { document.getElementById('addUnitModal').classList.add('open'); }
    function closeAddUnitModal() { document.getElementById('addUnitModal').classList.remove('open'); }
</script>
@endpush
