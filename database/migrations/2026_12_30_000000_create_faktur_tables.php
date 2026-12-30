<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ksp_faktur', function (Blueprint $t) {
            $t->id();
            $t->string('nomor')->nullable()->unique();
            $t->date('tanggal');
            $t->string('kode_customer');
            $t->string('nama_customer');
            $t->string('pembayaran');
            $t->date('jatuh_tempo')->nullable();
            $t->decimal('total', 18, 2);
            $t->timestamps();
        });
        Schema::create('ksp_faktur_item', function (Blueprint $t) {
            $t->id();
            $t->foreignId('faktur_id')->constrained('ksp_faktur')->cascadeOnDelete();
            $t->string('nama');
            $t->decimal('qty', 18, 2);
            $t->decimal('harga', 18, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ksp_faktur_item');
        Schema::dropIfExists('ksp_faktur');
    }
};
