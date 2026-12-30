@extends('posksp.layout')
@section('title', 'Faktur Penjualan - POS KSP')
@section('content')
@php $gaya = 'display:block;width:100%;padding:10px;margin-top:6px;border-radius:14px;font:inherit'; @endphp
<main>
<h1 style="font-size:clamp(34px,5vw,56px)">Faktur Penjualan 🧾</h1>
<form class="c full" method="POST" action="{{ url('posksp/faktur') }}">
    @csrf
    @if ($errors->any())<p role="alert" style="color:#d81e4a;background:#fff;padding:10px;border-radius:14px">{{ $errors->first() }}</p>@endif
    @if ($customer->isEmpty())<p>Isi dulu <a href="{{ url('posksp/customer-data-customer') }}">Data Customer</a>.</p>@endif
    <label>Customer<select name="kode_customer" required style="{{ $gaya }}"><option value="">Pilih customer</option>
        @foreach ($customer as $c)<option value="{{ $c->kode }}" @selected(old('kode_customer') === $c->kode)>{{ $c->nama }}{{ ($saldo[$c->kode] ?? 0) > 0 ? ' (saldo Rp '.number_format($saldo[$c->kode], 0, ',', '.').')' : '' }}</option>@endforeach
    </select></label>
    <label>Warehouse<select name="warehouse" required style="{{ $gaya }}">@foreach ($warehouse as $w)<option @selected(old('warehouse') === $w)>{{ $w }}</option>@endforeach</select></label>
    <label>Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', now('Asia/Jakarta')->toDateString()) }}" required></label>
    <label>Pembayaran<select name="pembayaran" id="bayar" style="{{ $gaya }}"><option>Tunai</option><option @selected(old('pembayaran') === 'Tempo')>Tempo</option></select></label>
    <label id="jt">Jatuh tempo<input type="date" name="jatuh_tempo" value="{{ old('jatuh_tempo') }}"></label>
    <datalist id="barang">@foreach ($barang as $b)<option value="{{ $b->nama }}">@endforeach</datalist>
    <h2>Barang</h2>
    <div id="baris"></div>
    <button type="button" id="tambah">Tambah barang ➕</button>
    <p style="font-size:28px;font-weight:800">Total: <span id="total">Rp 0</span></p>
    <label>Uang diterima (Rp)<input type="number" name="bayar" min="0" step="any" value="{{ old('bayar') }}" placeholder="Tunai: kosong = uang pas"></label>
    <p>Saldo customer dipotong otomatis. Kelebihan bayar disimpan untuk order berikutnya.</p>
    @error('limit')<label><input type="checkbox" name="lewati" value="1" style="display:inline;width:auto"> Tetap simpan</label>@enderror
    <button type="submit">Simpan faktur 💾</button>
</form>
<section class="c full"><h2>Faktur terakhir</h2>
    <div class="scroll"><table><thead><tr><th>Nomor</th><th>Customer</th><th>Total</th><th>Jatuh tempo</th></tr></thead><tbody>
    @forelse ($daftar as $f)
        <tr><td><a href="{{ url('posksp/faktur/' . $f->id) }}">{{ $f->nomor }}</a></td><td>{{ $f->nama_customer }}</td><td>Rp {{ number_format($f->total, 0, ',', '.') }}</td><td>{{ $f->jatuh_tempo ?? 'Tunai' }}</td></tr>
    @empty
        <tr><td colspan="4">Belum ada faktur.</td></tr>
    @endforelse
    </tbody></table></div>
</section>
</main>
<script>
(() => {
    let n = 0;
    const hitung = () => {
        let t = 0;
        baris.querySelectorAll('div').forEach(d => { const i = d.querySelectorAll('input'); t += i[1].value * i[2].value; });
        total.textContent = 'Rp ' + t.toLocaleString('id-ID');
    };
    const buat = (v = {}) => {
        const d = document.createElement('div'), k = n++;
        d.style.cssText = 'display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;align-items:center';
        [['nama', 'Nama barang', 'text', 3], ['qty', 'Jumlah', 'number', 1], ['harga', 'Harga satuan', 'number', 2]].forEach(([key, label, type, lebar]) => {
            const i = document.createElement('input');
            Object.assign(i, { name: `item[${k}][${key}]`, placeholder: label, type, required: true, value: v[key] ?? '' });
            i.setAttribute('aria-label', label);
            if (type === 'number') { i.min = '0.01'; i.step = 'any'; } else i.setAttribute('list', 'barang');
            i.style.flex = lebar + ' 1 90px';
            d.append(i);
        });
        const x = document.createElement('button');
        x.type = 'button'; x.textContent = '✕'; x.setAttribute('aria-label', 'Hapus baris');
        x.onclick = () => { if (baris.children.length > 1) { d.remove(); hitung(); } };
        d.append(x);
        baris.append(d);
    };
    const tempo = () => { jt.hidden = bayar.value !== 'Tempo'; jt.querySelector('input').required = !jt.hidden; };
    const lama = Object.values(@json(old('item', [])));
    (lama.length ? lama : [{}]).forEach(buat);
    tambah.onclick = () => buat();
    baris.oninput = hitung;
    bayar.onchange = tempo;
    tempo(); hitung();
})();
</script>
@endsection
