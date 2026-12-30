<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motorcycles', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('brand', 50);
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('odometer');
            $table->string('transmission')->default('Otomatis / CVT');
            $table->string('transmission_short', 30)->default('Matic');
            $table->string('engine_cc')->default('156.9 cc');
            $table->string('engine_cc_short', 30)->default('160 cc');
            $table->string('color');
            $table->string('plate_number', 30)->nullable();
            $table->string('plate_region')->default('B (DKI Jakarta Selatan)');
            $table->string('tax_status')->default('Aktif');
            $table->string('key_info')->default('Smart Key 2 Remote');
            $table->string('frame_number')->nullable();
            $table->string('engine_number')->nullable();
            $table->string('ownership_status')->default('Tangan ke-1 (Perorangan)');
            $table->string('completeness')->default('STNK, BPKB, Faktur');
            $table->string('location')->default('Showroom Cilandak, Jakarta Selatan');
            $table->unsignedBigInteger('buy_price');
            $table->unsignedBigInteger('sell_price');
            $table->boolean('is_negotiable')->default(true);
            $table->unsignedInteger('stock')->default(1);
            $table->string('status', 20)->default('tersedia'); // tersedia, dibooking, terjual
            $table->text('description')->nullable();
            $table->string('main_image');
            $table->json('gallery_images')->nullable();
            $table->string('stnk_image')->nullable();
            $table->string('bpkb_image')->nullable();
            $table->date('sold_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};
