@extends('posksp.layout')
@section('title', 'Stok & PO - POS KSP')
@section('content')
@php $g = 'padding:8px;border-radius:12px;font:inherit;max-width:100%'; @endphp
<main>
<h1>Stok & PO 📦</h1>
@if (session('pesan'))<div class="full t" role="status">{{ session('pesan') }}</div>@endif
<section class="c full"><h2>Stok menipis atau habis</h2>
    <div class="scroll"><table><thead><tr><th>Barang</th><th>Warehouse</th><th>Stok</th><th>Minimum</th></tr></thead><tbody>
    @forelse ($menipis as $m)
        <tr><td>{{ $m->nama }}</td><td>{{ $m->warehouse }}</td><td>{{ (float) $m->stok }}{{ $m->stok <= 0 ? ' (habis)' : '' }}</td><td>{{ (float) $m->stok_minimum }}</td></tr>
    @empty
        <tr><td colspan="4">Stok aman.</td></tr>
    @endforelse
    </tbody></table></div>
</section>
<section class="c full"><h2>Purchase order otomatis</h2>
    @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
    @forelse ($po as $p)
        <div style="margin-bottom:14px"><b>{{ $p->nama }}</b> · {{ $p->warehouse }} · {{ $p->status }}
        @if ($p->status === 'Draf')
            <form method="POST" action="{{ url('posksp/po/'.$p->id) }}" style="display:flex;gap:8px;flex-wrap:wrap">
                @csrf
                <input type="number" name="qty" value="{{ (float) $p->qty }}" min="0.01" step="any" aria-label="Jumlah" style="{{ $g }}">
                <select name="suplier" aria-label="Suplier" style="{{ $g }}"><option value="">Pilih suplier</option>@foreach ($suplier as $s)<option @selected($p->suplier === $s)>{{ $s }}</option>@endforeach</select>
                <button name="aksi" value="setujui">Setujui</button>
                <button name="aksi" value="batal">Batal</button>
            </form>
        @else
            · {{ (float) $p->qty }} dari {{ $p->suplier ?? '-' }}
        @endif
        </div>
    @empty
        <p>Belum ada PO.</p>
    @endforelse
</section>
</main>
@endsection
