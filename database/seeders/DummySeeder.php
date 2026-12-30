<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// 500 data dummy. Semua ditandai "DMY" atau "[dummy]" supaya bisa dihapus.
class DummySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->hapus();
            $this->isi();
        });
    }

    public function hapus(): void
    {
        foreach (['ksp_customer', 'ksp_barang', 'ksp_supplier', 'ksp_piutang', 'ksp_hutang', 'ksp_stok', 'ksp_kategori', 'ksp_saldo_awal', 'ksp_warehouse'] as $t) {
            DB::table($t)->where('kode', 'like', 'DMY%')->delete();
        }
        $id = DB::table('ksp_faktur')->where('kode_customer', 'like', 'DMY%')->pluck('id');
        DB::table('ksp_faktur_item')->whereIn('faktur_id', $id)->delete();
        DB::table('ksp_faktur')->whereIn('id', $id)->delete();
        DB::table('ksp_transaksi')->where('keterangan', 'like', '[dummy]%')->delete();
        DB::table('ksp_limit')->where('ket', '[dummy]')->delete();
        $u = DB::table('users')->where('email', 'like', '%@dummy.test')->pluck('id');
        DB::table('ksp_sales_akses')->whereIn('user_id', $u)->delete();
        DB::table('ksp_ro')->whereIn('user_id', $u)->delete();
        DB::table('ksp_customer_varian')->where('kode_customer', 'like', 'DMY%')->delete();
        DB::table('users')->whereIn('id', $u)->delete();
        DB::table('ksp_limit_tambahan')->where('ket', '[dummy]')->delete();
        DB::table('ksp_area')->where('nama', 'like', '[dummy]%')->delete();
        DB::table('ksp_grup')->where('nama', 'like', '[dummy]%')->delete();
        DB::table('ksp_coa')->where('produk', 'like', '[dummy]%')->delete();
    }

    private function sales(array $kota, array $produk): void
    {
        foreach ([1, 2] as $n) {
            $sandi = \Illuminate\Support\Str::password(12, true, true, false);
            $id = DB::table('users')->insertGetId(['name' => "Sales Contoh $n", 'email' => "sales$n@dummy.test", 'password' => bcrypt($sandi), 'role' => 'sales', 'created_at' => now(), 'updated_at' => now()]);
            $area = array_slice($kota, ($n - 1) * 3, 3);
            foreach (['area' => $area, 'varian' => array_slice($produk, ($n - 1) * 5, 5)] as $tipe => $daftar) {
                foreach ($daftar as $nilai) {
                    DB::table('ksp_sales_akses')->insert(['user_id' => $id, 'tipe' => $tipe, 'nilai' => $nilai]);
                }
            }
            $toko = DB::table('ksp_customer')->where('kode', 'like', 'DMY%')->whereIn('area', $area);
            (clone $toko)->update(['sales_id' => $id]);
            foreach ($toko->pluck('kode') as $i => $kode) {
                foreach ([0, 1] as $j) {
                    DB::table('ksp_customer_varian')->insert(['kode_customer' => $kode, 'varian' => $produk[($n - 1) * 5 + ($i + $j) % 5]]);
                }
                DB::table('ksp_faktur')->where('kode_customer', $kode)->update(['sales_id' => $id]);
            }
            $this->command?->info("Login sales: sales$n@dummy.test  password: $sandi");
        }
    }

    private function isi(): void
    {
        $kota = ['BANDUNG 1', 'BANDUNG 2', 'CIREBON', 'GARUT', 'TASIK', 'SUBANG'];
        $orang = ['Asep', 'Dedi', 'Rina', 'Wati', 'Ujang', 'Neng', 'Budi', 'Sari', 'Agus', 'Lilis'];
        $produk = ['Sosis Sapi', 'Sosis Ayam', 'Dimsum', 'Bakso', 'Nugget', 'Kentang Goreng', 'Siomay', 'Otak-otak', 'Cireng', 'Risoles'];
        $isiPer = ['250 gr', '500 gr', '1 kg', 'isi 10', 'isi 25'];
        $waktu = ['created_at' => now(), 'updated_at' => now()];
        $kode = fn ($huruf, $n) => 'DMY-' . $huruf . str_pad($n, 3, '0', STR_PAD_LEFT);
        $namaToko = fn ($n) => 'Toko ' . $orang[($n - 1) % 10] . ' ' . $n;
        $namaBarang = fn ($n) => $produk[($n - 1) % 10] . ' ' . $isiPer[intdiv($n - 1, 10) % 5];
        $namaSup = fn ($n) => 'Suplier Contoh ' . $n;
        $tanggal = fn () => now()->subDays(random_int(0, 180))->toDateString();

        // 5 kategori
        foreach (['Sosis', 'Dimsum', 'Bakso', 'Nugget', 'Camilan'] as $i => $nama) {
            DB::table('ksp_kategori')->insert($waktu + ['kode' => $kode('K', $i + 1), 'nama' => $nama, 'varian_utama' => $nama . ' Original']);
        }
        // 6 warehouse + 6 area
        foreach ($kota as $i => $nama) {
            DB::table('ksp_warehouse')->insert($waktu + ['kode' => $kode('W', $i + 1), 'nama' => $nama]);
            DB::table('ksp_area')->insert($waktu + ['nama' => '[dummy] ' . $nama]);
        }
        // 2 grup
        foreach (['Grosir', 'Eceran'] as $nama) {
            DB::table('ksp_grup')->insert($waktu + ['nama' => '[dummy] ' . $nama]);
        }
        // 30 saldo awal
        foreach (range(1, 30) as $n) {
            DB::table('ksp_saldo_awal')->insert($waktu + ['kode' => $kode('B', $n), 'nama' => $namaBarang($n), 'qty' => random_int(10, 300), 'hpp' => random_int(8, 60) * 1000]);
        }
        // 12 mapping COA
        foreach (range(1, 12) as $n) {
            $baris = ['produk' => '[dummy] ' . $produk[($n - 1) % 10], 'area' => $kota[$n % 6]];
            foreach (['kas' => 11, 'persediaan' => 12, 'utang' => 21, 'piutang' => 13, 'pendapatan' => 41, 'hpp' => 51, 'retur' => 42, 'kerugian' => 61, 'tabungan' => 22, 'piutang_sales' => 14] as $kolom => $awal) {
                $baris[$kolom] = $awal . '.999.' . str_pad($n, 2, '0', STR_PAD_LEFT);
            }
            DB::table('ksp_coa')->insert($waktu + $baris);
        }
        // 3 limit tambahan
        foreach (range(1, 3) as $n) {
            DB::table('ksp_limit_tambahan')->insert($waktu + ['tanggal' => $tanggal(), 'limit_piutang' => $n * 1000000, 'limit_faktur' => $n, 'limit_top' => 7 * $n, 'ket' => '[dummy]']);
        }
        // 100 customer
        foreach (range(1, 100) as $n) {
            DB::table('ksp_customer')->insert($waktu + [
                'kode' => $kode('C', $n), 'nama' => $namaToko($n), 'alamat' => 'Jl. Contoh No. ' . $n,
                'area' => $kota[$n % 6], 'grup' => $n % 2 ? 'Grosir' : 'Eceran', 'varian' => $produk[$n % 10],
                'tabungan' => random_int(0, 50) * 10000, 'jatuh_tempo' => [7, 14, 30][$n % 3] . ' hari', 'status' => 'Aktif',
            ]);
        }
        // 50 barang + 50 stok
        foreach (range(1, 50) as $n) {
            DB::table('ksp_barang')->insert($waktu + [
                'kode' => $kode('B', $n), 'nama' => $namaBarang($n), 'kategori' => 'Frozen food', 'varian' => $produk[($n - 1) % 10],
                'hpp' => random_int(8, 60) * 1000, 'margin' => random_int(2, 10) * 1000,
                'satuan' => 'Pack', 'bentuk_kirim' => 'Dus', 'isi' => '20', 'status' => 'Aktif',
            ]);
            DB::table('ksp_stok')->insert($waktu + [
                'warehouse' => $kota[$n % 6], 'kode' => $kode('B', $n), 'nama' => $namaBarang($n), 'stok' => random_int(0, 500),
            ]);
        }
        // 20 suplier + 20 hutang
        foreach (range(1, 20) as $n) {
            DB::table('ksp_supplier')->insert($waktu + ['kode' => $kode('S', $n), 'nama' => $namaSup($n), 'alamat' => 'Jl. Pemasok No. ' . $n, 'telp' => '-']);
            DB::table('ksp_hutang')->insert($waktu + ['kode' => $kode('S', $n), 'nama' => $namaSup($n), 'jumlah' => random_int(5, 300) * 100000]);
        }
        // 60 piutang
        foreach (range(1, 60) as $n) {
            DB::table('ksp_piutang')->insert($waktu + [
                'kode' => $kode('C', $n), 'nama' => $namaToko($n), 'lancar' => random_int(1, 80) * 50000,
                'macet' => $n % 6 ? 0 : random_int(1, 20) * 50000, 'pinjaman' => 0,
            ]);
        }
        // 80 faktur
        foreach (range(1, 80) as $n) {
            $c = random_int(1, 100);
            $tgl = $tanggal();
            $qty = random_int(1, 40);
            $harga = random_int(10, 70) * 1000;
            $tempo = $n % 2 === 0;
            $id = DB::table('ksp_faktur')->insertGetId($waktu + [
                'tanggal' => $tgl, 'kode_customer' => $kode('C', $c), 'nama_customer' => $namaToko($c),
                'pembayaran' => $tempo ? 'Tempo' : 'Tunai',
                'jatuh_tempo' => $tempo ? date('Y-m-d', strtotime("$tgl +14 days")) : null, 'total' => $qty * $harga,
            ]);
            DB::table('ksp_faktur')->where('id', $id)->update(['nomor' => 'DMY-FK-' . $id]);
            DB::table('ksp_faktur_item')->insert(['faktur_id' => $id, 'nama' => $namaBarang(random_int(1, 50)), 'qty' => $qty, 'harga' => $harga]);
        }
        // 55 transaksi, tersebar ke semua menu
        $menu = config('posksp_transaksi');
        $jenis = array_keys($menu);
        foreach (range(1, 55) as $n) {
            $j = $jenis[$n % count($jenis)];
            $pihak = match ($menu[$j][2]) {
                'Customer' => $namaToko(random_int(1, 100)),
                'Suplier' => $namaSup(random_int(1, 20)),
                default => $kota[$n % 6],
            };
            DB::table('ksp_transaksi')->insert($waktu + [
                'jenis' => $j, 'tanggal' => $tanggal(), 'pihak' => $pihak,
                'keterangan' => '[dummy] ' . $namaBarang(random_int(1, 50)),
                'qty' => random_int(1, 50), 'nilai' => random_int(1, 200) * 25000,
            ]);
        }
        $this->sales($kota, $produk);
        // 1 limit
        DB::table('ksp_limit')->insert($waktu + [
            'tanggal' => now()->toDateString(), 'limit_piutang' => 5000000, 'limit_faktur' => 5, 'limit_top' => 30, 'ket' => '[dummy]',
        ]);
    }
}
