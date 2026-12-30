@extends('posksp.layout')
@section('title', $h['judul'] . ' - POS KSP')
@section('content')
<main>
<h1 style="font-size:clamp(34px,5vw,56px)">{{ $h['judul'] }}</h1>

@foreach ($h['kartu'] as [$label, $nilai, $ket])
<section class="c {{ $loop->first ? 'bl' : 'pk' }}" style="grid-column:span 3"><h2>{{ $label }}</h2><div class="n" style="font-size:clamp(30px,4vw,48px);overflow-wrap:anywhere">{{ $nilai }}</div>{{ $ket }}</section>
@endforeach

@if ($h['tombol'])
<div class="full" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
@foreach ($h['tombol'] as $t)
<button type="button" @class(['act' => ! in_array($t, ['Cetak', 'Export Excel'])]) @if($t === 'Cetak') data-pdf="halaman" @endif @if($t === 'Export Excel') data-export @endif style="background:{{ ['Tambah'=>'#c8ff3d','Ubah'=>'#ff8a1f','Hapus'=>'#ff7ac6','Cetak'=>'#6ee7ff','Export Excel'=>'#c8ff3d'][$t] ?? '#fff' }}">{{ $t === 'Cetak' ? 'Export PDF' : $t }}</button>
@endforeach
<span class="note" role="status"></span>
</div>
@endif

@if ($h['filter'])
<section class="c full" style="display:flex;gap:16px;flex-wrap:wrap">
@foreach ($h['filter'] as $f)
<label style="flex:1 1 220px">{{ $f }}<select style="display:block;width:100%;padding:10px;margin-top:6px;border-radius:14px;font:inherit"><option>Pilih {{ $f }}</option></select></label>
@endforeach
</section>
@endif

@if ($h['daftar'])
<section class="c full"><h2>Data {{ $h['judul'] }}</h2>
@foreach ($h['daftar'] as $item)
<details style="border-bottom:2px solid #8886"><summary>{{ $item }}</summary><small>Belum ada data rincian.</small></details>
@endforeach
</section>
@endif

@foreach ($h['tabel'] as $i => $t)
<section class="c full"><h2>{{ $t['judul'] }}</h2>
<input type="search" data-t="t{{ $i }}" placeholder="Cari..." aria-label="Cari di {{ $t['judul'] }}">
<div class="scroll"><table id="t{{ $i }}">
<thead><tr>@foreach ($t['kolom'] as $k)<th data-sort style="cursor:pointer">{{ $k }} ↕</th>@endforeach</tr></thead>
<tbody>
@forelse ($t['baris'] as $baris)
<tr>@foreach ($baris as $v)<td>{{ $v }}</td>@endforeach</tr>
@empty
<tr><td colspan="{{ count($t['kolom']) }}">Belum ada data.</td></tr>
@endforelse
</tbody></table></div>
<small>Menampilkan {{ count($t['baris']) }} data contoh @if($t['total']) dari {{ $t['total'] }} @endif</small>
</section>
@endforeach
</main>
<script src="{{ asset('posksp-assets/tabel.js') }}"></script>
@endsection
