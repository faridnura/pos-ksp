@extends('posksp.layout')
@section('title', 'Penerimaan Barang - POS KSP')
@section('content')
@php $g = 'display:block;width:100%;padding:10px;margin-top:6px;border-radius:14px;font:inherit'; @endphp
<main>
<h1>Penerimaan Barang 📥</h1>
@if (session('pesan'))<div class="full t" role="status">{{ session('pesan') }}</div>@endif
<form class="c full" method="GET"><h2>1. Cek stok dulu</h2>
    <label>Warehouse<select name="warehouse" style="{{ $g }}">@foreach ($warehouse as $w)<option @selected(($cek['warehouse'] ?? '') === $w)>{{ $w }}</option>@endforeach</select></label>
    <label>Barang<select name="kode" style="{{ $g }}">@foreach ($barang as $b)<option value="{{ $b->kode }}" @selected(($cek['kode'] ?? '') === $b->kode)>{{ $b->nama }}</option>@endforeach</select></label>
    <button type="submit">Cek stok 🔍</button>
</form>
@if ($cek)
    <form class="c full" method="POST" action="{{ url('posksp/penerimaan') }}">
        @csrf <h2>2. Terima barang</h2>
        <p>Stok sekarang <b>{{ $cek['stok'] }}</b>, RO terbuka <b>{{ $cek['butuh'] }}</b>, saran pengadaan <b>{{ $cek['saran'] }}</b>.</p>
        @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
        <input type="hidden" name="warehouse" value="{{ $cek['warehouse'] }}"><input type="hidden" name="kode" value="{{ $cek['kode'] }}">
        <label>Suplier<input name="suplier" value="{{ old('suplier') }}" required></label>
        <label>Jumlah diterima<input type="number" name="qty" min="0.01" step="any" value="{{ old('qty') }}" required></label>
        <label><input type="checkbox" name="lebih" value="1" style="display:inline;width:auto"> Tetap terima walau melebihi saran</label>
        <button type="submit">Terima 📦</button>
    </form>
@endif
<section class="c full"><h2>Riwayat</h2>
    <div class="scroll"><table><thead><tr><th>Tanggal</th><th>Suplier</th><th>Barang</th><th>Varian</th><th>Jumlah</th></tr></thead><tbody>
    @foreach ($riwayat as $d)<tr><td>{{ $d->tanggal }}</td><td>{{ $d->pihak }}</td><td>{{ $d->keterangan }}</td><td>{{ $d->varian }}</td><td>{{ (float) $d->qty }}</td></tr>@endforeach
    </tbody></table></div>
</section>
</main>
@endsection
