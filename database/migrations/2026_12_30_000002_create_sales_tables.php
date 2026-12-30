<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('admin'));
        Schema::table('ksp_customer', fn (Blueprint $t) => $t->unsignedBigInteger('sales_id')->nullable()->index());
        if (! Schema::hasColumn('ksp_barang', 'varian')) {
            Schema::table('ksp_barang', fn (Blueprint $t) => $t->string('varian')->nullable());
        }
        Schema::table('ksp_faktur', fn (Blueprint $t) => $t->unsignedBigInteger('sales_id')->nullable()->index());
        Schema::table('ksp_faktur_item', fn (Blueprint $t) => $t->string('varian')->nullable());
        Schema::table('ksp_transaksi', fn (Blueprint $t) => $t->string('varian')->nullable());
        Schema::create('ksp_sales_akses', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->index();
            $t->string('tipe');
            $t->string('nilai');
        });
        Schema::create('ksp_customer_varian', function (Blueprint $t) {
            $t->id();
            $t->string('kode_customer')->index();
            $t->string('varian');
        });
        Schema::create('ksp_ro', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->index();
            $t->date('tanggal');
            $t->string('warehouse');
            $t->string('kode_customer');
            $t->string('nama_customer');
            $t->string('varian');
            $t->string('kode_barang');
            $t->string('barang');
            $t->decimal('qty', 18, 2);
            $t->string('status')->default('Open');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['ksp_ro', 'ksp_customer_varian', 'ksp_sales_akses'] as $t) {
            Schema::dropIfExists($t);
        }
        foreach (['users' => 'role', 'ksp_customer' => 'sales_id', 'ksp_barang' => 'varian', 'ksp_faktur' => 'sales_id', 'ksp_faktur_item' => 'varian', 'ksp_transaksi' => 'varian'] as $tabel => $kolom) {
            Schema::table($tabel, fn (Blueprint $t) => $t->dropColumn($kolom));
        }
    }
};
