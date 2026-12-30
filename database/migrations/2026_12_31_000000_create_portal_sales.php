<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint as B;
use Illuminate\Support\Facades\Schema as S;

return new class extends Migration {
    public function up(): void {
        S::table('ksp_ro', function (B $t) { $t->string('no_ro')->nullable()->index(); $t->decimal('harga', 18, 2)->default(0); $t->string('no_sj')->nullable(); $t->unsignedBigInteger('faktur_id')->nullable(); });
        $dasar = function (B $t) { $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->date('tanggal'); $t->unsignedBigInteger('faktur_id')->index(); $t->string('status')->default('Menunggu'); $t->string('catatan')->nullable(); $t->timestamps(); };
        S::create('ksp_pembayaran', function (B $t) use ($dasar) { $dasar($t); $t->decimal('nominal', 18, 2); $t->string('metode'); $t->string('bukti')->nullable(); });
        S::create('ksp_retur', function (B $t) use ($dasar) { $dasar($t); $t->unsignedBigInteger('item_id'); $t->string('barang'); $t->string('varian')->nullable(); $t->decimal('qty', 18, 2); $t->decimal('nilai', 18, 2); $t->string('alasan'); });
        S::create('ksp_target', function (B $t) { $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->date('mulai'); $t->date('selesai'); $t->string('area')->nullable(); $t->string('varian')->nullable(); $t->decimal('nilai', 18, 2); $t->timestamps(); });
    }
    public function down(): void {
        foreach (['ksp_pembayaran', 'ksp_retur', 'ksp_target'] as $n) S::dropIfExists($n);
        S::table('ksp_ro', fn (B $t) => $t->dropColumn(['no_ro', 'harga', 'no_sj', 'faktur_id']));
    }
};
