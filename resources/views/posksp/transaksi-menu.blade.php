@extends('posksp.layout')
@section('title', $menu[0] . ' - POS KSP')
@section('content')
@php
    [$judul, $ikon, $pihak, $ket] = $menu;
    $hariIni = now('Asia/Jakarta')->toDateString();
    $rp = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
    $bulanIni = $data->filter(fn ($d) => str_starts_with($d->tanggal, substr($hariIni, 0, 7)));
@endphp
<main>
<h1 style="font-size:clamp(34px,5vw,56px)">{{ $judul }} {{ $ikon }}</h1>
@if (session('pesan'))<div class="full t" role="status">{{ session('pesan') }}</div>@endif
@foreach ([['Hari ini', 'or', $data->where('tanggal', $hariIni)->count() . ' data'], ['Bulan ini', 'bl', $bulanIni->count() . ' data'], ['Nilai bulan ini', 'pk', $rp($bulanIni->sum('nilai'))]] as [$label, $warna, $angka])
    <section class="c {{ $warna }}"><h2>{{ $label }}</h2><div style="font-size:clamp(28px,4vw,42px);font-weight:800;overflow-wrap:anywhere">{{ $angka }}</div></section>
@endforeach
<form class="c full" method="POST" action="{{ url('posksp/transaksi-data/' . $jenis) }}">
    @csrf
    <h2>Tambah data</h2>
    @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
    <label>Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', $hariIni) }}" required></label>
    <label>{{ $pihak }}<input name="pihak" value="{{ old('pihak') }}" required maxlength="255"></label>
    <label>{{ $ket }}<input name="keterangan" value="{{ old('keterangan') }}" required maxlength="255"></label>
    @if ($jenis === 'penjualan-surat-jalan')
        <label>Varian<input name="varian" list="varian" required><datalist id="varian">@foreach (\App\Support\Sales::semuaVarian() as $v)<option value="{{ $v }}">@endforeach</datalist></label>
    @endif
    <label>Jumlah barang<input type="number" step="any" name="qty" value="{{ old('qty') }}"></label>
    <label>Nilai (Rp)<input type="number" step="any" name="nilai" value="{{ old('nilai') }}"></label>
    <button type="submit">Simpan 💾</button>
</form>
<section class="c full"><h2>Daftar data</h2>
    <input type="search" data-t="daftar" placeholder="Cari..." aria-label="Cari data">
    <div class="scroll"><table id="daftar"><thead><tr><th>Tanggal</th><th>{{ $pihak }}</th><th>{{ $ket }}</th><th>Varian</th><th>Jumlah</th><th>Nilai</th><th></th></tr></thead><tbody>
    @forelse ($data as $d)
        <tr><td>{{ $d->tanggal }}</td><td>{{ $d->pihak }}</td><td>{{ $d->keterangan }}</td><td>{{ $d->varian ?? '-' }}</td><td>{{ (float) $d->qty }}</td><td>{{ $rp($d->nilai) }}</td>
            <td><form method="POST" action="{{ url("posksp/transaksi-data/$jenis/$d->id") }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button type="submit" aria-label="Hapus">🗑️</button></form></td></tr>
    @empty
        <tr><td colspan="7">Belum ada data. Isi form di atas untuk menambah.</td></tr>
    @endforelse
    </tbody></table></div>
</section>
</main>
@endsection
