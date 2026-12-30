@extends('posksp.layout')
@section('title', 'Dashboard Transaksi - POS KSP')
@section('content')
@php
    $grup = [
        ['🛒 Penjualan', 'or', ['penjualan-surat-jalan' => 'Surat Jalan', 'penjualan-faktur-penjualan' => 'Faktur Penjualan', 'penjualan-retur-penjualan' => 'Retur Penjualan']],
        ['📦 Persediaan', 'bl', ['persediaan-purchase-orders' => 'Purchase Orders', 'persediaan-penerimaan-barang' => 'Penerimaan Barang', 'persediaan-retur-pembelian' => 'Retur Pembelian', 'persediaan-mutasi-barang' => 'Mutasi Barang', 'persediaan-mutasi-stok-jenis' => 'Mutasi Stok Jenis', 'persediaan-stok-opname' => 'Stok Opname', 'persediaan-koreksi-stok' => 'Koreksi Stok']],
        ['💵 Kasir', 'pk', ['kasir-pembayaran-piut-cust' => 'Pembayaran Piut. Cust.', 'kasir-pembayaran-hut-supp' => 'Pembayaran Hut. Supp.']],
        ['🗂️ Back Office', '', ['back-office-kontrabon-piutang' => 'Kontrabon Piutang', 'back-office-mutasi-piutang' => 'Mutasi Piutang', 'back-office-adjustment' => 'Adjustment', 'back-office-transaksi-dibatalkan' => 'Transaksi Dibatalkan']],
    ];
    $faktur = fn () => \Illuminate\Support\Facades\DB::table('ksp_faktur');
    $hariIni = now('Asia/Jakarta')->toDateString();
    $rp = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
    $angka = [
        ['🧾 Faktur hari ini', 'or', $faktur()->whereDate('tanggal', $hariIni)->count()],
        ['💰 Penjualan hari ini', 'bl', $rp($faktur()->whereDate('tanggal', $hariIni)->sum('total'))],
        ['⏰ Tempo lewat tanggal', 'pk', $faktur()->whereDate('jatuh_tempo', '<', $hariIni)->count()],
    ];
@endphp
<main>
<h1 style="font-size:clamp(36px,6vw,64px)">Pusat Transaksi 🛒</h1>
@foreach ($angka as [$judul, $warna, $nilai])
    <section class="c {{ $warna }}"><h2>{{ $judul }}</h2><div style="font-size:clamp(28px,4vw,42px);font-weight:800;overflow-wrap:anywhere">{{ $nilai }}</div></section>
@endforeach
@foreach ($grup as [$judul, $warna, $menu])
    <section class="c {{ $warna }}" style="grid-column:span 3"><h2>{{ $judul }}</h2>
        @foreach ($menu as $url => $nama)
            <a class="t" href="{{ url('posksp/' . $url) }}" style="text-decoration:none;color:#17122b"><span>{{ $nama }}</span><b>✅ Aktif</b></a>
        @endforeach
    </section>
@endforeach
</main>
@endsection
