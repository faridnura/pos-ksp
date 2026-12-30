@extends('posksp.layout')
@section('title', 'RO - POS KSP')
@section('content')
@php $g = 'display:block;width:100%;padding:10px;margin-top:6px;border-radius:14px;font:inherit'; @endphp
<main>
<h1>Daftar RO 📋</h1>
@if (session('pesan'))<div class="full t" role="status">{{ session('pesan') }}</div>@endif
<form class="c full" method="POST" action="{{ url('posksp/ro') }}">
    @csrf <h2>RO baru</h2>
    @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
    <label>Warehouse<select name="warehouse" required style="{{ $g }}">@foreach ($warehouse as $w)<option>{{ $w }}</option>@endforeach</select></label>
    <label>Customer<select name="kode_customer" id="toko" required style="{{ $g }}"><option value="">Pilih toko</option>@foreach ($customer as $c)<option value="{{ $c->kode }}">{{ $c->nama }}</option>@endforeach</select></label>
    <label>Produk (mengikuti toko)<select name="kode_barang" id="produk" required style="{{ $g }}"></select></label>
    <label>Jumlah<input type="number" name="qty" min="0.01" step="any" required></label>
    <button type="submit">Simpan RO 💾</button>
</form>
<form class="c full" method="GET"><h2>Filter</h2>
    @foreach (['warehouse' => $warehouse->combine($warehouse), 'varian' => array_combine($varian, $varian), 'kode_customer' => $customer->pluck('nama', 'kode'), 'status' => ['Open' => 'Open', 'Selesai' => 'Selesai']] as $nama => $opsi)
        <select name="{{ $nama }}" aria-label="{{ $nama }}" style="{{ $g }}"><option value="">Semua {{ ['warehouse' => 'warehouse', 'varian' => 'varian', 'kode_customer' => 'customer', 'status' => 'status'][$nama] }}</option>
            @foreach ($opsi as $v => $t)<option value="{{ $v }}" @selected(request($nama) === (string) $v)>{{ $t }}</option>@endforeach
        </select>
    @endforeach
    <button type="submit">Terapkan 🔎</button>
</form>
<section class="c full"><h2>Total per varian</h2>
    @forelse ($perVarian as $p)<div class="t"><span>{{ $p->varian }}</span><b>{{ (float) $p->total }}</b></div>@empty<p>Belum ada RO.</p>@endforelse
</section>
<section class="c full"><h2>Rincian</h2>
    <div class="scroll"><table><thead><tr><th>Varian</th><th>Tanggal</th><th>Toko</th><th>Warehouse</th><th>Produk</th><th>Jumlah</th><th>Status</th></tr></thead><tbody>
    @foreach ($data as $d)
        <tr><td>{{ $d->varian }}</td><td>{{ $d->tanggal }}</td><td>{{ $d->nama_customer }}</td><td>{{ $d->warehouse }}</td><td>{{ $d->barang }}</td><td>{{ (float) $d->qty }}</td><td>
        @if ($d->status === 'Open' && auth()->user()->role !== 'sales')
            <form method="POST" action="{{ url('posksp/ro-selesai/' . $d->id) }}">@csrf<button type="submit">Selesai ✔</button></form>
        @else {{ $d->status }} @endif
        </td></tr>
    @endforeach
    </tbody></table></div>
</section>
</main>
<script>
(() => {
    const barang = @json($barang), boleh = @json($boleh);
    const isi = () => {
        const v = boleh[toko.value] || [];
        produk.replaceChildren(...barang.filter(b => v.includes(b.varian)).map(b => new Option(`${b.nama} (${b.varian})`, b.kode)));
    };
    toko.onchange = isi; isi();
})();
</script>
@endsection
