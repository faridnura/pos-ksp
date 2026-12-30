@extends('posksp.layout')
@section('title', 'Warehouse - POS KSP')
@section('content')
<main>
<h1>Warehouse</h1><section class="c bl"><h2>🏬 Total warehouse</h2><div class="n">20</div>Jumlah warehouse s.d hari ini</section><div class="full" style="display:flex;gap:10px;flex-wrap:wrap"><button class="act">➕ Tambah</button><button class="act" style="background:var(--or)">✏️ Ubah</button><button class="act" style="background:var(--pk)">🗑️ Hapus</button><span class="note" role="status"></span></div><section class="c full"><h2>Data Warehouse</h2><input type="search" data-t="tw" placeholder="Cari..." aria-label="Cari di Data Warehouse"><div class="scroll"><table id="tw"><thead><tr><th>Kode</th><th>Nama</th></tr></thead><tbody>
@foreach ($data['warehouse'] as $row)
<tr>@foreach ($row as $v)<td>{{ $v }}</td>@endforeach</tr>
@endforeach
</tbody></table></div><small>Menampilkan 6 dari 20 (yang terlihat di screenshot).</small></section>
</main>
@endsection
