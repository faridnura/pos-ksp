<?php
namespace App\Support;
use Illuminate\Support\Facades\DB;

class Portal {
    public static function faktur(?int $uid = null) {
        $bayar = DB::table('ksp_pembayaran')->where('status', 'Disetujui')->groupBy('faktur_id')->selectRaw('faktur_id, sum(nominal) n')->pluck('n', 'faktur_id');
        $retur = DB::table('ksp_retur')->where('status', 'Disetujui')->groupBy('faktur_id')->selectRaw('faktur_id, sum(nilai) n')->pluck('n', 'faktur_id');
        return DB::table('ksp_faktur')->when($uid, fn ($q) => $q->where('sales_id', $uid))->orderByDesc('tanggal')->get()->each(function ($f) use ($bayar, $retur) {
            $awal = $f->saldo_dipakai + min($f->bayar, $f->total - $f->saldo_dipakai);
            $f->terbayar = $awal + ($bayar[$f->id] ?? 0);
            $f->sisa = max(0, round($f->total - $f->terbayar - ($retur[$f->id] ?? 0), 2));
        });
    }
    // Target diprorata sesuai jumlah hari yang beririsan dengan periode
    public static function capaian(int $uid, $dari, $sampai): array {
        $target = DB::table('ksp_target')->where('user_id', $uid)->get()->sum(function ($t) use ($dari, $sampai) {
            $a = max($t->mulai, $dari->toDateString()); $b = min($t->selesai, $sampai->toDateString());
            $hari = fn ($x, $y) => (strtotime($y) - strtotime($x)) / 86400 + 1;
            return $a > $b ? 0 : $t->nilai * $hari($a, $b) / $hari($t->mulai, $t->selesai);
        });
        $rentang = [$dari->toDateString(), $sampai->toDateString()];
        $real = DB::table('ksp_faktur')->where('sales_id', $uid)->whereBetween('tanggal', $rentang)->sum('total')
            - DB::table('ksp_retur')->where('user_id', $uid)->where('status', 'Disetujui')->whereBetween('tanggal', $rentang)->sum('nilai');
        return ['target' => $target, 'real' => $real, 'persen' => $target > 0 ? round($real / $target * 100) : 0, 'sisa' => max(0, $target - $real)];
    }
}
