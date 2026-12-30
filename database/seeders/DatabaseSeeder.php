<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Motorcycle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['email' => 'owner@reymoto.id'],
            [
                'name' => 'Reyhan Maulana',
                'password' => Hash::make('password123'),
                'role' => 'pemilik',
                'is_active' => true,
                'can_manage_units' => true,
                'can_manage_transactions' => true,
                'can_view_finance' => true,
                'joined_at' => '2024-01-12',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dimas.admin@reymoto.id'],
            [
                'name' => 'Dimas Anggara',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
                'can_manage_units' => true,
                'can_manage_transactions' => true,
                'can_view_finance' => false,
                'joined_at' => '2024-03-24',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti.kasir@reymoto.id'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => false,
                'can_manage_units' => false,
                'can_manage_transactions' => true,
                'can_view_finance' => false,
                'joined_at' => '2024-02-01',
            ]
        );

        $vario = Motorcycle::updateOrCreate(
            ['slug' => 'honda-vario-160-cbs-active-2023'],
            [
                'sku' => 'RM-JKT-0021',
                'name' => 'Honda Vario 160 CBS Active 2023',
                'brand' => 'Honda',
                'year' => 2023,
                'odometer' => 12400,
                'transmission' => 'Otomatis / V-Matic',
                'transmission_short' => 'Matic',
                'engine_cc' => '156.9 cc (4-Katup eSP+ Berpendingin Cairan)',
                'engine_cc_short' => '160 cc',
                'color' => 'Grande Matte Black (Orisinil)',
                'plate_number' => 'B 4821 SGZ',
                'plate_region' => 'B (DKI Jakarta Selatan) - Genap',
                'tax_status' => 'Aktif s/d November 2027',
                'key_info' => 'Smart Key 2 Remote + Barcode Darurat',
                'frame_number' => 'MH1KFR11*PK******',
                'engine_number' => 'KFR1E1******',
                'ownership_status' => 'Tangan ke-1 (Perorangan)',
                'completeness' => 'STNK, BPKB, Faktur',
                'location' => 'Gerai Cilandak, Jakarta Selatan',
                'buy_price' => 19500000,
                'sell_price' => 22800000,
                'is_negotiable' => true,
                'stock' => 1,
                'status' => 'tersedia',
                'description' => 'Unit tangan pertama perorangan, pemakaian apik dalam kota Jakarta. Servis rutin bengkel resmi AHASS.',
                'main_image' => 'images/reymoto/vario-160.png',
                'gallery_images' => [
                    'images/reymoto/vario-g1.png',
                    'images/reymoto/vario-g2.png',
                    'images/reymoto/vario-g3.png',
                    'images/reymoto/vario-g4.png',
                    'images/reymoto/vario-g5.png',
                ],
                'stnk_image' => 'images/reymoto/stnk-sample.png',
                'bpkb_image' => 'images/reymoto/bpkb-sample.png',
            ]
        );

        $nmax = Motorcycle::updateOrCreate(
            ['slug' => 'yamaha-nmax-155-2022'],
            [
                'sku' => 'REY-2022-NMX-002',
                'name' => 'Yamaha NMAX 155 2022',
                'brand' => 'Yamaha',
                'year' => 2022,
                'odometer' => 18200,
                'transmission' => 'Otomatis / CVT',
                'transmission_short' => 'Matic',
                'engine_cc' => '155.09 cc (Blue Core VVA)',
                'engine_cc_short' => '155 cc',
                'color' => 'Matte Grey Metallic',
                'plate_number' => 'B 3192 TZX',
                'plate_region' => 'B (DKI Jakarta Selatan) - Genap',
                'tax_status' => 'Aktif s/d Agustus 2027',
                'key_info' => 'Keyless Smart Key 2 Remote',
                'frame_number' => 'MH3SG561*NK******',
                'engine_number' => 'G3M5E0******',
                'ownership_status' => 'Tangan ke-1 (Perorangan)',
                'completeness' => 'STNK, BPKB, Faktur',
                'location' => 'Gerai Cilandak, Jakarta Selatan',
                'buy_price' => 23800000,
                'sell_price' => 27500000,
                'is_negotiable' => true,
                'stock' => 1,
                'status' => 'dibooking',
                'description' => 'Yamaha NMAX 155 kondisi istimewa, mesin halus responsif, kaki-kaki nyaman siap touring atau harian.',
                'main_image' => 'images/reymoto/nmax-155.png',
                'gallery_images' => [
                    'images/reymoto/rec-nmax.png',
                    'images/reymoto/nmax-155.png',
                    'images/reymoto/vario-g3.png',
                    'images/reymoto/vario-g4.png',
                    'images/reymoto/vario-g6.png',
                ],
                'stnk_image' => 'images/reymoto/stnk-sample.png',
                'bpkb_image' => 'images/reymoto/bpkb-sample.png',
            ]
        );

        $beat = Motorcycle::updateOrCreate(
            ['slug' => 'honda-beat-deluxe-2023'],
            [
                'sku' => 'REY-2023-BET-003',
                'name' => 'Honda BeAT Deluxe 2023',
                'brand' => 'Honda',
                'year' => 2023,
                'odometer' => 8100,
                'transmission' => 'Otomatis / CVT',
                'transmission_short' => 'Matic',
                'engine_cc' => '109.5 cc (eSP ISS Irit BBM)',
                'engine_cc_short' => '110 cc',
                'color' => 'Matte Black Deluxe',
                'plate_number' => 'B 5402 WQA',
                'plate_region' => 'B (DKI Jakarta Selatan) - Genap',
                'tax_status' => 'Aktif s/d Mei 2027',
                'key_info' => '2 Kunci Asli + Buku Servis',
                'frame_number' => 'MH1JM911*PK******',
                'engine_number' => 'JM91E1******',
                'ownership_status' => 'Tangan ke-1 (Perorangan)',
                'completeness' => 'STNK, BPKB, Faktur',
                'location' => 'Gerai Cilandak, Jakarta Selatan',
                'buy_price' => 14100000,
                'sell_price' => 16300000,
                'is_negotiable' => true,
                'stock' => 1,
                'status' => 'tersedia',
                'description' => 'Motor lincah super irit untuk mobilitas harian kota, odometer rendah asli tanpa reset.',
                'main_image' => 'images/reymoto/beat-deluxe.png',
                'gallery_images' => [
                    'images/reymoto/beat-deluxe.png',
                    'images/reymoto/vario-g2.png',
                    'images/reymoto/vario-g3.png',
                    'images/reymoto/vario-g5.png',
                    'images/reymoto/vario-g6.png',
                ],
                'stnk_image' => 'images/reymoto/stnk-sample.png',
                'bpkb_image' => 'images/reymoto/bpkb-sample.png',
            ]
        );

        $pcx = Motorcycle::updateOrCreate(
            ['slug' => 'honda-pcx-160-abs-2021'],
            [
                'sku' => 'RMT-PCX21-88',
                'name' => 'Honda PCX 160 ABS 2021',
                'brand' => 'Honda',
                'year' => 2021,
                'odometer' => 24100,
                'transmission' => 'Otomatis / CVT',
                'transmission_short' => 'Matic',
                'engine_cc' => '156.9 cc (HSTC + ABS)',
                'engine_cc_short' => '160 cc',
                'color' => 'Pearl White',
                'plate_number' => 'B 6511 EFR',
                'plate_region' => 'B (DKI Jakarta Selatan)',
                'tax_status' => 'Masa Berlaku Aman',
                'key_info' => 'Smart Key 2 Remote',
                'frame_number' => 'MH1KF471*MK******',
                'engine_number' => 'KF47E1******',
                'ownership_status' => 'Tangan ke-1 (Perorangan)',
                'completeness' => 'STNK, BPKB, Faktur',
                'location' => 'Gerai Cilandak, Jakarta Selatan',
                'buy_price' => 25900000,
                'sell_price' => 29800000,
                'is_negotiable' => false,
                'stock' => 0,
                'status' => 'terjual',
                'description' => 'Surat lengkap (STNK, BPKB, Faktur) telah diserahterimakan kepada pembeli sah.',
                'main_image' => 'images/reymoto/pcx-160.png',
                'gallery_images' => [
                    'images/reymoto/pcx-g1.png',
                    'images/reymoto/pcx-g2.png',
                    'images/reymoto/pcx-g3.png',
                    'images/reymoto/pcx-g4.png',
                    'images/reymoto/pcx-g5.png',
                ],
                'stnk_image' => 'images/reymoto/stnk-sample.png',
                'bpkb_image' => 'images/reymoto/bpkb-sample.png',
                'sold_at' => '2026-12-15',
            ]
        );

        Motorcycle::updateOrCreate(
            ['slug' => 'yamaha-aerox-155-connected-2022'],
            [
                'sku' => 'REY-2022-ARX-005',
                'name' => 'Yamaha Aerox 155 Connected 2022',
                'brand' => 'Yamaha',
                'year' => 2022,
                'odometer' => 15100,
                'transmission' => 'Otomatis / CVT',
                'transmission_short' => 'Matic',
                'engine_cc' => '155.09 cc (VVA Connected)',
                'engine_cc_short' => '155 cc',
                'color' => 'Cyan Silver Racing',
                'plate_number' => 'B 4018 KLP',
                'plate_region' => 'B (DKI Jakarta Selatan) - Genap',
                'tax_status' => 'Aktif s/d Oktober 2027',
                'key_info' => 'Smart Key + Y-Connect Ready',
                'frame_number' => 'MH3SG641*NK******',
                'engine_number' => 'G3M9E0******',
                'ownership_status' => 'Tangan ke-1 (Perorangan)',
                'completeness' => 'STNK, BPKB, Faktur',
                'location' => 'Gerai Cilandak, Jakarta Selatan',
                'buy_price' => 21800000,
                'sell_price' => 25400000,
                'is_negotiable' => true,
                'stock' => 1,
                'status' => 'tersedia',
                'description' => 'Desain sporty agresif dengan performa VVA bertenaga, bodi mulus tanpa bekas jatuh atau banjir.',
                'main_image' => 'images/reymoto/aerox-155.png',
                'gallery_images' => [
                    'images/reymoto/aerox-155.png',
                    'images/reymoto/rec-aerox.png',
                    'images/reymoto/vario-g3.png',
                    'images/reymoto/vario-g4.png',
                    'images/reymoto/vario-g6.png',
                ],
                'stnk_image' => 'images/reymoto/stnk-sample.png',
                'bpkb_image' => 'images/reymoto/bpkb-sample.png',
            ]
        );

        Motorcycle::updateOrCreate(
            ['slug' => 'honda-scoopy-prestige-smartkey-2023'],
            [
                'sku' => 'REY-2023-SCP-006',
                'name' => 'Honda Scoopy Prestige Smartkey 2023',
                'brand' => 'Honda',
                'year' => 2023,
                'odometer' => 6900,
                'transmission' => 'Otomatis / CVT',
                'transmission_short' => 'Matic',
                'engine_cc' => '109.5 cc (eSP Smart Key)',
                'engine_cc_short' => '110 cc',
                'color' => 'Prestige Green Matte',
                'plate_number' => 'B 6822 RMT',
                'plate_region' => 'B (DKI Jakarta Selatan) - Genap',
                'tax_status' => 'Aktif s/d Desember 2027',
                'key_info' => 'Smart Key 2 Remote + Barcode',
                'frame_number' => 'MH1JM021*PK******',
                'engine_number' => 'JM02E1******',
                'ownership_status' => 'Tangan ke-1 (Perorangan)',
                'completeness' => 'STNK, BPKB, Faktur',
                'location' => 'Gerai Cilandak, Jakarta Selatan',
                'buy_price' => 18200000,
                'sell_price' => 21200000,
                'is_negotiable' => true,
                'stock' => 1,
                'status' => 'tersedia',
                'description' => 'Skuter retro modern elegan, warna favorit Prestige Green dengan kilometer sangat rendah.',
                'main_image' => 'images/reymoto/scoopy-prestige.png',
                'gallery_images' => [
                    'images/reymoto/scoopy-prestige.png',
                    'images/reymoto/vario-g2.png',
                    'images/reymoto/vario-g3.png',
                    'images/reymoto/vario-g5.png',
                    'images/reymoto/vario-g6.png',
                ],
                'stnk_image' => 'images/reymoto/stnk-sample.png',
                'bpkb_image' => 'images/reymoto/bpkb-sample.png',
            ]
        );

        Booking::updateOrCreate(
            ['booking_code' => 'RM-0012'],
            [
                'invoice_number' => 'INV/20261218/REY/0012',
                'motorcycle_id' => $nmax->id,
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '+62 812-3456-7890',
                'booking_date' => '2026-12-26',
                'booking_time' => '10.00',
                'notes' => 'Cek fisik sekaligus serah terima STNK & BPKB di showroom.',
                'amount' => 27500000,
                'payment_method' => 'qris',
                'payment_submitted_at' => now()->subHours(3),
                'status' => 'menunggu_pembayaran',
                'delivery_location' => 'Showroom Reymoto Cilandak',
            ]
        );

        Booking::updateOrCreate(
            ['booking_code' => 'RM-0011'],
            [
                'invoice_number' => 'INV/20261217/REY/0011',
                'motorcycle_id' => $vario->id,
                'customer_name' => 'Hendra Wijaya',
                'customer_phone' => '+62 813-9876-1122',
                'booking_date' => '2026-12-17',
                'booking_time' => '14.00',
                'notes' => 'Unit dikirim kurir ke Jakarta Selatan.',
                'amount' => 22800000,
                'payment_method' => 'bca',
                'payment_submitted_at' => now()->subDays(7),
                'status' => 'dikonfirmasi',
                'confirmed_by' => $owner->id,
                'confirmed_at' => now()->subDays(7),
                'delivery_location' => 'Unit Dikirim Kurir',
            ]
        );

        Booking::updateOrCreate(
            ['booking_code' => 'RM-0010'],
            [
                'invoice_number' => 'INV/20261215/REY/0010',
                'motorcycle_id' => $pcx->id,
                'customer_name' => 'Rizky Pratama',
                'customer_phone' => '+62 821-4455-6677',
                'booking_date' => '2026-12-15',
                'booking_time' => '11.00',
                'notes' => 'Sudah lunas dan unit telah diterima.',
                'amount' => 29800000,
                'payment_method' => 'mandiri',
                'payment_submitted_at' => now()->subDays(9),
                'status' => 'dikonfirmasi',
                'confirmed_by' => $owner->id,
                'confirmed_at' => now()->subDays(9),
                'delivery_location' => 'Showroom Reymoto Cilandak',
            ]
        );

        Booking::updateOrCreate(
            ['booking_code' => 'RM-0009'],
            [
                'invoice_number' => 'INV/20261212/REY/0009',
                'motorcycle_id' => $beat->id,
                'customer_name' => 'Andi Setiawan',
                'customer_phone' => '+62 857-2233-4455',
                'booking_date' => '2026-12-12',
                'booking_time' => '13.00',
                'notes' => 'Dibatalkan karena pergantian unit.',
                'amount' => 16300000,
                'payment_method' => 'qris',
                'status' => 'dibatalkan',
                'delivery_location' => 'Showroom Reymoto Cilandak',
            ]
        );
    }
}
