@extends('posksp.layout')
@section('title', 'Mapping COA - POS KSP')
@section('content')
<main>
<h1>Mapping COA</h1><div class="full" style="display:flex;gap:10px;flex-wrap:wrap"><button class="act">➕ Tambah</button><button class="act" style="background:var(--or)">✏️ Ubah</button><button class="act" style="background:var(--pk)">🗑️ Hapus</button><span class="note" role="status"></span></div><section class="c full"><h2>Mapping COA</h2><input type="search" data-t="tc" placeholder="Cari..." aria-label="Cari di Mapping COA"><div class="scroll"><table id="tc"><thead><tr><th>Produk</th><th>Area</th><th>Kas</th><th>Persediaan</th><th>Utang</th><th>Piutang</th><th>Pendapatan</th><th>HPP</th><th>Retur</th><th>Kerugian</th><th>Tabungan</th></tr></thead><tbody>
@foreach ($data['coa'] as $row)
<tr>@foreach ($row as $v)<td>{{ $v }}</td>@endforeach</tr>
@endforeach
</tbody></table></div><small>Menampilkan baris yang terlihat di screenshot.</small></section>
</main>
@endsection
