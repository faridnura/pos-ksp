<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'POS KSP')</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('posksp-assets/app.css') }}?v=5">
<script>try{const t=localStorage.getItem('tema');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
</head>
<body>
@if (auth()->user()->role === 'sales')
<aside>
<h2>POS KSP</h2>
<a class="menu" href="{{ url('posksp/s') }}">🏠 Homepage</a>
<details><summary>🛵 Sales</summary><a class="menu" href="{{ url('posksp/s/ro') }}">RO / PO</a>
<a class="menu" href="{{ url('posksp/s/warehouse') }}">Warehouse</a><a class="menu" href="{{ url('posksp/s/varian') }}">Varian Produk</a>
<a class="menu" href="{{ url('posksp/s/customer') }}">Customer</a>
<a class="menu" href="{{ url('posksp/s/pembayaran') }}">Pembayaran</a>
<a class="menu" href="{{ url('posksp/s/target') }}">Target Sales</a>
<a class="menu" href="{{ url('posksp/s/retur') }}">Retur Produk</a>
</details>
<details><summary>📄 Laporan</summary><a class="menu" href="{{ url('posksp/s/faktur') }}">Faktur</a>
<a class="menu" href="{{ url('posksp/s/piutang') }}">Piutang Customer</a>
<a class="menu" href="{{ url('posksp/s/penjualan') }}">Penjualan</a>
<a class="menu" href="{{ url('posksp/s/rekap') }}">Rekap</a></details>
</aside>
@else
<aside>
<b><a href="{{ route('posksp.dashboard') }}" style="color:inherit;text-decoration:none">POS KSP</a></b><small>Navigasi utama</small>
<details name="m"><summary>📦 File Induk</summary><details class="sub" name="s"><summary>Barang</summary><a href="{{ url('posksp/barang-kategori-barang') }}">Kategori Barang</a><a href="{{ url('posksp/barang-barang') }}">Barang</a><a href="{{ url('posksp/barang-saldo-awal-barang') }}">Saldo Awal Barang</a><a href="{{ url('posksp/barang-stok-barang') }}">Stok Barang</a></details><details class="sub" name="s"><summary>Customer</summary><a href="{{ url('posksp/customer-area-customer') }}">Area Customer</a><a href="{{ url('posksp/customer-grup-customer') }}">Grup Customer</a><a href="{{ url('posksp/customer-data-customer') }}">Data Customer</a><a href="{{ url('posksp/customer-saldo-piutang') }}">Saldo Piutang</a><a href="{{ url('posksp/customer-limit-piutang') }}">Limit Piutang</a></details><details class="sub" name="s"><summary>Supplier</summary><a href="{{ url('posksp/supplier-data-supplier') }}">Data Supplier</a><a href="{{ url('posksp/supplier-saldo-hutang') }}">Saldo Hutang</a></details><a href="{{ url('posksp/warehouse') }}">Warehouse</a><a href="{{ url('posksp/mapping-coa') }}">Mapping COA</a></details>
<details name="m"><summary>🛒 Transaksi</summary><a href="{{ url('posksp/transaksi') }}">📊 Dashboard Transaksi</a><details class="sub" name="s"><summary>Penjualan</summary><a href="{{ url('posksp/penjualan-surat-jalan') }}">Surat Jalan</a><a href="{{ url('posksp/penjualan-faktur-penjualan') }}">Faktur Penjualan</a><a href="{{ url('posksp/penjualan-retur-penjualan') }}">Retur Penjualan</a></details><details class="sub" name="s"><summary>Persediaan</summary><a href="{{ url('posksp/persediaan-purchase-orders') }}">Purchase Orders</a><a href="{{ url('posksp/persediaan-penerimaan-barang') }}">Penerimaan Barang</a><a href="{{ url('posksp/persediaan-retur-pembelian') }}">Retur Pembelian</a><a href="{{ url('posksp/persediaan-mutasi-barang') }}">Mutasi Barang</a><a href="{{ url('posksp/persediaan-mutasi-stok-jenis') }}">Mutasi Stok Jenis</a><a href="{{ url('posksp/persediaan-stok-opname') }}">Stok Opname</a><a href="{{ url('posksp/persediaan-koreksi-stok') }}">Koreksi Stok</a></details><details class="sub" name="s"><summary>Kasir</summary><a href="{{ url('posksp/kasir-pembayaran-piut-cust') }}">Pembayaran Piut. Cust.</a><a href="{{ url('posksp/kasir-pembayaran-hut-supp') }}">Pembayaran Hut. Supp.</a></details><details class="sub" name="s"><summary>Back Office</summary><a href="{{ url('posksp/back-office-kontrabon-piutang') }}">Kontrabon Piutang</a><a href="{{ url('posksp/back-office-mutasi-piutang') }}">Mutasi Piutang</a><a href="{{ url('posksp/back-office-adjustment') }}">Adjustment</a><a href="{{ url('posksp/back-office-transaksi-dibatalkan') }}">Transaksi Dibatalkan</a></details></details>
<a class="menu" href="{{ url('posksp/accounting') }}">💵 Accounting</a>
<a class="menu" href="{{ url('posksp/sales') }}">🛵 Sales</a>
<a class="menu" href="{{ url('posksp/ro') }}">📋 Daftar RO</a>
@php $menipis = \App\Support\Stok::menipis()->count(); @endphp
<a class="menu" href="{{ url('posksp/po') }}">📦 Stok & PO @if ($menipis)<b role="status">🔔 {{ $menipis }}</b>@endif</a>
<a class="menu" href="{{ url('posksp/verifikasi') }}">📥 Verifikasi Sales</a>
<a class="menu" href="{{ url('posksp/target-sales') }}">🎯 Target Sales</a>
<a class="menu" href="{{ url('posksp/supplier') }}">🚚 Input Supplier</a>
<a class="menu" href="{{ url('posksp/rekap') }}">📊 Rekap Sales</a>
<a class="menu" href="{{ url('posksp/kelola-sales') }}">🧑‍💼 Kelola Sales</a>
<a class="menu" href="{{ url('posksp/customer-produk') }}">✅ Customer & Produk</a>
<details name="m"><summary>📄 Laporan</summary><a href="{{ url('posksp/laporan-penjualan') }}">Penjualan</a><a href="{{ url('posksp/laporan-pembelian') }}">Pembelian</a><a href="{{ url('posksp/laporan-keuangan') }}">Keuangan</a></details>
<details name="m"><summary>⚙️ Settings</summary><a href="{{ url('posksp/akun-saya') }}">Akun Saya</a></details>
</aside>
@endif
<script>
(()=>{
const a=document.querySelector('aside');
const aktif=[...a.querySelectorAll('a')].find(l=>l.pathname===location.pathname&&!l.closest('b'));
if(aktif){aktif.setAttribute('aria-current','page');for(let d=aktif.closest('details');d;d=d.parentElement.closest('details'))d.open=true}
try{a.scrollTop=+sessionStorage.getItem('sisi')||0}catch(e){}
addEventListener('pagehide',()=>{try{sessionStorage.setItem('sisi',a.scrollTop)}catch(e){}});
})();
</script>
<div class="page">
<style>
#kepala{display:flex;justify-content:flex-end;padding:10px 16px;background:var(--card);border-bottom:3px solid #17122b;position:relative;z-index:20}
#kepala details{position:relative}
#kepala summary{display:flex;align-items:center;gap:10px;margin:0;padding:4px 14px 4px 4px;border:2px solid #8887;background:none;color:inherit}
#kepala summary::after{content:"▾";rotate:none}
#kepala .foto{width:36px;height:36px;border-radius:50%;object-fit:cover;background:#c8ff3d;color:#17122b;display:grid;place-items:center}
#kepala .nama{max-width:40vw;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#kepala .isi{position:absolute;right:0;top:calc(100% + 8px);width:230px;padding:8px;background:var(--card);border:2px solid #17122b;border-radius:16px;box-shadow:4px 4px 0 #17122b}
#kepala .isi a{display:block;padding:10px 12px;text-decoration:none}
#kepala .isi button{width:100%;margin-top:6px;padding:8px}
</style>
<header id="kepala">
<details>
<summary>@if (auth()->user()->foto)<img class="foto" src="{{ url('posksp/akun-saya') }}?foto={{ md5(auth()->user()->foto) }}" alt="">@else<span class="foto">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>@endif<span class="nama">{{ auth()->user()->name }}</span></summary>
<div class="isi">
<a href="{{ url('posksp/akun-saya') }}">Profil & Pengaturan</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
</div>
</details>
</header>
@yield('content')
<footer>Copyright © 2024 - 2026 PT KIRANA SEMESTA PANGAN. All rights reserved. · Version 7.4.22</footer>
</div>
<button id="tema" type="button" style="position:fixed;right:16px;bottom:calc(16px + env(safe-area-inset-bottom,0px));z-index:25;width:auto"></button>
<script src="{{ asset('posksp-assets/app.js') }}?v=2"></script>
<script src="{{ asset('posksp-assets/pdf.js') }}"></script>
</body>
</html>
