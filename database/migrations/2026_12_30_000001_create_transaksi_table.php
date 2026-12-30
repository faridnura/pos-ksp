<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ksp_transaksi', function (Blueprint $t) {
            $t->id();
            $t->string('jenis')->index();
            $t->date('tanggal');
            $t->string('pihak');
            $t->string('keterangan');
            $t->decimal('qty', 18, 2)->default(0);
            $t->decimal('nilai', 18, 2)->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ksp_transaksi');
    }
};
