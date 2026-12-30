<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('ksp_barang', 'stok_minimum')) {
            Schema::table('ksp_barang', fn (Blueprint $t) => $t->decimal('stok_minimum', 18, 2)->default(0));
        }
        Schema::table('ksp_faktur', function (Blueprint $t) {
            $t->string('warehouse')->nullable();
            foreach (['saldo_awal', 'saldo_dipakai', 'bayar', 'saldo_akhir'] as $k) {
                $t->decimal($k, 18, 2)->default(0);
            }
        });
        Schema::create('ksp_saldo_customer', function (Blueprint $t) {
            $t->id();
            $t->string('kode_customer')->unique();
            $t->decimal('saldo', 18, 2)->default(0);
        });
        Schema::create('ksp_po', function (Blueprint $t) {
            $t->id();
            $t->string('warehouse');
            $t->string('kode');
            $t->string('nama');
            $t->decimal('qty', 18, 2);
            $t->string('suplier')->nullable();
            $t->string('status')->default('Draf');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ksp_po');
        Schema::dropIfExists('ksp_saldo_customer');
        Schema::table('ksp_faktur', fn (Blueprint $t) => $t->dropColumn(['warehouse', 'saldo_awal', 'saldo_dipakai', 'bayar', 'saldo_akhir']));
    }
};
