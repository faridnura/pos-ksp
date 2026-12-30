@extends('posksp.layout')
@section('title', 'Customer dan Produk - POS KSP')
@section('content')
<main>
<h1>Customer & Produk ✅</h1>
@if (session('pesan'))<div class="full t" role="status">{{ session('pesan') }}</div>@endif
<form class="c full" method="GET"><input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari toko" aria-label="Cari toko"><button type="submit">Cari 🔎</button></form>
@foreach ($customer as $c)
    <form class="c full" method="POST" action="{{ url('posksp/customer-produk/' . $c->id) }}">
        @csrf
        <h2>{{ $c->nama }} <small>{{ $c->area }}</small></h2>
        <label>Sales
            <select name="sales_id" style="padding:8px;border-radius:14px;font:inherit"><option value="">Belum ada</option>
            @foreach ($sales as $s)
                @if (! isset($area[$s->id]) || $area[$s->id]->contains('nilai', $c->area) || $c->sales_id == $s->id)
                    <option value="{{ $s->id }}" @selected($c->sales_id == $s->id)>{{ $s->name }}</option>
                @endif
            @endforeach
            </select>
        </label>
        <p>
        @foreach ($varian as $v)
            <label style="display:inline-block;margin-right:12px"><input type="checkbox" name="varian[]" value="{{ $v }}" style="display:inline;width:auto" @checked(($pilih[$c->kode] ?? collect())->contains('varian', $v))> {{ $v }}</label>
        @endforeach
        </p>
        <button type="submit">Simpan</button>
    </form>
@endforeach
<div class="full">
    @if ($customer->previousPageUrl())<a href="{{ $customer->previousPageUrl() }}">← Sebelumnya</a>@endif
    @if ($customer->nextPageUrl())<a href="{{ $customer->nextPageUrl() }}">Berikutnya →</a>@endif
</div>
</main>
@endsection
