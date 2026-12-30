<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('admin')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
            $table->boolean('can_manage_units')->default(true)->after('is_active');
            $table->boolean('can_manage_transactions')->default(true)->after('can_manage_units');
            $table->boolean('can_view_finance')->default(false)->after('can_manage_transactions');
            $table->date('joined_at')->nullable()->after('can_view_finance');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'is_active',
                'can_manage_units',
                'can_manage_transactions',
                'can_view_finance',
                'joined_at',
            ]);
        });
    }
};
