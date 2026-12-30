@extends('posksp.layout')
@section('title', $f->nomor . ' - POS KSP')
@section('content')
@php
    $rp = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
    $wa = "Faktur {$f->nomor}\nCustomer: {$f->nama_customer}\nTotal: {$rp($f->total)}\nSaldo dipakai: {$rp($f->saldo_dipakai)}\nSisa saldo: {$rp($f->saldo_akhir)}\nPembayaran: {$f->pembayaran}" . ($f->jatuh_tempo ? "\nJatuh tempo: {$f->jatuh_tempo}" : '');
@endphp
<style>@media print{aside,footer,button,#notif,.tanpa-cetak{display:none!important}.page{margin:0!important}.c{opacity:1!important;scale:1!important;background:#fff!important;color:#000!important;box-shadow:none!important}body{background:#fff!important;color:#000}}</style>
<main>
@if (session('pesan'))<div class="full t" role="status">{{ session('pesan') }}</div>@endif
<section class="c full"><h2>Faktur {{ $f->nomor }}</h2>
    <p>PT KIRANA SEMESTA PANGAN<br>Customer: <b>{{ $f->nama_customer }}</b><br>Tanggal: {{ $f->tanggal }}<br>Pembayaran: {{ $f->pembayaran }}{{ $f->jatuh_tempo ? ', jatuh tempo ' . $f->jatuh_tempo : '' }}</p>
    <div class="scroll"><table><thead><tr><th>Barang</th><th>Varian</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
    @foreach ($item as $i)<tr><td>{{ $i->nama }}</td><td>{{ $i->varian ?? '-' }}</td><td>{{ (float) $i->qty }}</td><td>{{ $rp($i->harga) }}</td><td>{{ $rp($i->qty * $i->harga) }}</td></tr>@endforeach
    </tbody></table></div>
    <p style="font-size:24px;font-weight:800;text-align:right">Total {{ $rp($f->total) }}</p>
    <p style="text-align:right">Saldo awal {{ $rp($f->saldo_awal) }}<br>Saldo dipakai {{ $rp($f->saldo_dipakai) }}<br>Dibayar {{ $rp($f->bayar) }}<br>Sisa tagihan {{ $rp(max(0, $f->total - $f->saldo_dipakai - $f->bayar)) }}<br><b>Saldo untuk order berikutnya {{ $rp($f->saldo_akhir) }}</b></p>
</section>
<div class="full tanpa-cetak" style="display:flex;gap:16px;flex-wrap:wrap;align-items:center">
    <button type="button" id="pdf">Export PDF 📄</button>
    <a href="https://wa.me/?text={{ rawurlencode($wa) }}" target="_blank" rel="noopener">Kirim WhatsApp 💬</a>
    <a href="{{ url('posksp/penjualan-faktur-penjualan') }}">Buat faktur baru</a>
</div>
</main>
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('pdf').onclick = () => eksporPdf({
        judul: 'Faktur ' + @json($f->nomor),
        info: ['Customer: ' + @json($f->nama_customer), 'Tanggal: ' + @json($f->tanggal),
            'Pembayaran: ' + @json($f->pembayaran . ($f->jatuh_tempo ? ', jatuh tempo ' . $f->jatuh_tempo : ''))],
        tabel: [tabelPdf(document.querySelector('main table'))],
        ringkas: [
            ['Total', @json($rp($f->total)), true],
            ['Saldo awal', @json($rp($f->saldo_awal))],
            ['Saldo dipakai', @json($rp($f->saldo_dipakai))],
            ['Dibayar', @json($rp($f->bayar))],
            ['Sisa tagihan', @json($rp(max(0, $f->total - $f->saldo_dipakai - $f->bayar)))],
            ['Saldo untuk order berikutnya', @json($rp($f->saldo_akhir)), true],
        ],
    }, @json($f->nomor));
});
</script>
@endsection
