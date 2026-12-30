@extends('posksp.layout')
@section('title', $h['judul'] . ' - POS KSP')
@section('content')
<main>
<h1 style="font-size:clamp(34px,5vw,56px)">{{ $h['judul'] }}</h1>
@if (session('pesan'))<div class="full t" role="status">{{ session('pesan') }}</div>@endif
@if ($errors->any())<div class="full t" role="alert" style="background:var(--pk)">{{ $errors->first() }}</div>@endif

@foreach ($h['tabel'] as $nama => $t)
<section class="c full" data-crud data-url="{{ url("posksp/$halaman/data/$nama") }}"><h2>{{ $t['judul'] }} ({{ number_format($data[$nama]->count(), 0, ',', '.') }})</h2>
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px">
<button type="button" data-aksi="tambah">Tambah</button>
<button type="button" data-aksi="ubah" style="background:var(--or)">Ubah</button>
<button type="button" data-aksi="hapus" style="background:var(--pk)">Hapus</button>
<button type="button" data-pdf="section" style="background:var(--bl)">Export PDF</button>
<button type="button" data-export>Export Excel</button>
</div>
<form method="POST" hidden style="margin-bottom:16px">
@csrf
<input type="hidden" name="_method" value="POST">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:0 14px">
@foreach ($t['kolom'] as $k => [$label, $jenis])
<label>{{ $label }}<input name="{{ $k }}" type="{{ ['angka' => 'number', 'tanggal' => 'date'][$jenis] ?? 'text' }}" @if($jenis === 'angka') step="0.01" @endif @required($loop->first)></label>
@endforeach
</div>
<button type="submit">Simpan</button>
</form>
<input type="search" data-t="{{ $nama }}" placeholder="Cari..." aria-label="Cari di {{ $t['judul'] }}">
<div class="scroll"><table id="{{ $nama }}">
<thead><tr><th>Pilih</th>@foreach ($t['kolom'] as [$label, $jenis])<th data-sort style="cursor:pointer">{{ $label }} ↕</th>@endforeach</tr></thead>
<tbody>
@forelse ($data[$nama] as $row)
<tr data-row="{{ json_encode($row) }}"><td><input type="radio" name="pilih-{{ $nama }}" style="width:auto" aria-label="Pilih baris"></td>
@foreach ($t['kolom'] as $k => [$label, $jenis])<td>{{ $jenis === 'angka' ? number_format((float) $row->$k, 2) : $row->$k }}</td>@endforeach</tr>
@empty
<tr><td colspan="{{ count($t['kolom']) + 1 }}">Belum ada data.</td></tr>
@endforelse
</tbody></table></div>
</section>
@endforeach
</main>
<script src="{{ asset('posksp-assets/tabel.js') }}"></script>
<script src="{{ asset('posksp-assets/crud.js') }}"></script>
@endsection
