<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash};

class PortalSalesSeeder extends Seeder {
    public function run(): void {
        $isi = fn ($t, $k, $v = []) => DB::table($t)->updateOrInsert($k, $v);
        $isi('ksp_warehouse', ['nama' => 'Gudang Demo']);
        $isi('ksp_supplier', ['nama' => 'Supplier Demo']);
        foreach ([1 => ['Original', 'Bandung'], 2 => ['Pedas', 'Cimahi']] as $n => [$v, $area]) {
            $isi('users', ['email' => "sales$n@demo.test"], ['name' => "Sales Demo $n", 'password' => Hash::make('rahasia123'), 'role' => 'sales']);
            $id = DB::table('users')->where('email', "sales$n@demo.test")->value('id');
            $isi('ksp_sales_akses', ['user_id' => $id, 'tipe' => 'varian', 'nilai' => $v]);
            $isi('ksp_sales_akses', ['user_id' => $id, 'tipe' => 'area', 'nilai' => $area]);
            $isi('ksp_barang', ['kode' => "DEMO$n"], ['nama' => "Keripik Demo $v", 'varian' => $v]);
            $isi('ksp_stok', ['warehouse' => 'Gudang Demo', 'kode' => "DEMO$n"], ['nama' => "Keripik Demo $v", 'stok' => 100]);
            $isi('ksp_customer', ['kode' => "TOKO$n"], ['nama' => "Toko Demo $n", 'area' => $area, 'sales_id' => $id]);
            $isi('ksp_target', ['user_id' => $id, 'mulai' => now()->startOfMonth()->toDateString()], ['selesai' => now()->endOfMonth()->toDateString(), 'area' => $area, 'nilai' => 10000000]);
        }
    }
}
