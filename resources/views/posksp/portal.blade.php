@extends('posksp.layout')
@section('title', ucfirst($p).' - POS KSP')
@section('content')
@php
$rp = fn ($v) => 'Rp '.number_format($v, 0, ',', '.');
$u = fn ($x) => url('posksp/'.$x);
$opsi = fn ($list, $pilih = null) => new \Illuminate\Support\HtmlString(collect($list)->map(fn ($l, $v) => '<option value="'.e($v).'"'.($v == $pilih ? ' selected' : '').'>'.e($l).'</option>')->join(''));
$daftar = fn ($x) => collect($x)->mapWithKeys(fn ($v) => [$v => $v]);
@endphp
<link rel="stylesheet" href="{{ asset('posksp-assets/portal.css') }}?v=6">
<main class="block! max-w-6xl mx-auto px-4 pt-6 pb-24 md:px-8 md:pt-8
 [&_select]:w-full [&_input:not([type=checkbox])]:block [&_input:not([type=checkbox])]:w-full [&_select]:box-border [&_input]:box-border [&_select]:min-h-11 [&_input:not([type=checkbox])]:min-h-11
 [&_select]:rounded-xl [&_select]:border-2 [&_select]:border-gray-400 [&_input]:border-gray-400 [&_select]:bg-(--card) [&_input]:bg-(--card) [&_select]:text-(--ink) [&_input]:text-(--ink) [&_select]:px-3 [&_input]:m-0 [&_select]:text-base [&_input]:text-base [&_label]:m-0 [&_label]:leading-8 [&_select]:my-0 [&_form_button]:m-0 [&_h3]:mt-8 [&_h3]:mb-4
 [&_button]:min-h-10 [&_button]:px-4 [&_button]:py-2 [&_button]:text-sm [&_button]:justify-self-start [&_button]:self-end [&_button[value=Ditolak]]:bg-pink-300
 [&_table]:w-full [&_table]:text-sm [&_th]:p-3.5 [&_td]:p-3.5
 max-md:[&_table]:block max-md:[&_tbody]:block max-md:[&_tr]:block max-md:[&_tr:has(th)]:hidden max-md:[&_tr]:mt-4 max-md:[&_tr]:rounded-xl max-md:[&_tr]:border-2 max-md:[&_tr]:border-solid max-md:[&_tr]:border-gray-400 max-md:[&_tr]:px-4 max-md:[&_tr]:py-3
 max-md:[&_td]:flex max-md:[&_td]:justify-between max-md:[&_td]:gap-4 max-md:[&_td]:border-0 max-md:[&_td]:px-0 max-md:[&_td]:py-2 max-md:[&_td]:text-right max-md:[&_td]:whitespace-normal max-md:[&_td[data-l]]:before:content-[attr(data-l)] max-md:[&_td]:before:text-left max-md:[&_td]:before:opacity-60">
<h2 class="mt-0 mb-7 text-3xl md:text-4xl font-extrabold">{{ ['beranda'=>'Target vs realisasi','ro'=>'Request order','customer'=>'Customer saya','pembayaran'=>'Pembayaran','retur'=>'Retur produk','target'=>'Target sales','faktur'=>'Faktur penjualan','piutang'=>'Piutang customer','penjualan'=>'Laporan penjualan','verifikasi'=>'Verifikasi dari sales','akun'=>'Profil dan pengaturan','warehouse'=>'Warehouse','varian'=>'Varian produk','rekap'=>'Rekap sales, varian, dan area','sj'=>'Surat jalan','supplier'=>'Data supplier','kelolatarget'=>'Target sales'][$p] }}</h2>
@if (session('pesan'))<p class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto" role="status">{{ session('pesan') }}</p>@endif
@if ($errors->any())<p class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto" role="alert">{{ $errors->first() }}</p>@endif

@if (in_array($p, ['ro','penjualan']))
<form class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto grid grid-cols-[repeat(auto-fit,minmax(min(100%,200px),1fr))] items-end gap-x-5 gap-y-4 [&>b]:col-span-full [&>table]:col-span-full [&>div]:col-span-full">
<label>Dari<input type="date" name="dari" value="{{ request('dari') }}"></label><label>Sampai<input type="date" name="sampai" value="{{ request('sampai') }}"></label>
<select name="customer"><option value="">Semua toko</option>{{ $opsi($customer->pluck('nama','kode'), request('customer')) }}</select>
<select name="warehouse"><option value="">Semua warehouse</option>{{ $opsi($daftar($warehouse), request('warehouse')) }}</select>
<select name="varian"><option value="">Semua varian</option>{{ $opsi($daftar($varian), request('varian')) }}</select>
@if ($p === 'ro')<select name="status"><option value="">Semua status</option>{{ $opsi($daftar(['Open','Dikirim','Selesai','Ditolak']), request('status')) }}</select>
@else<select name="area"><option value="">Semua area</option>{{ $opsi($daftar($customer->pluck('area')->filter()->unique()), request('area')) }}</select>@endif
<button>Terapkan</button></form>
@endif

@if ($p === 'beranda')
@php $n = $riwayat->last(); $maks = max(1, $riwayat->max('target'), $riwayat->max('real')); @endphp
<form><select name="periode" onchange="this.form.submit()">{{ $opsi(['bulan'=>'Bulanan','minggu'=>'Mingguan'], request('periode')) }}</select></form>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-x-5 [&_b]:mt-2 [&_b]:block [&_b]:text-xl md:[&_b]:text-2xl [&_b]:break-words">@foreach (['Target'=>$rp($n['target']),'Realisasi'=>$rp($n['real']),'Pencapaian'=>$n['persen'].'%','Sisa target'=>$rp($n['sisa'])] as $l=>$v)<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto">{{ $l }}<b>{{ $v }}</b></div>@endforeach</div>
<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto"><p>Abu-abu: target. Oranye: realisasi.</p>@foreach ($riwayat as $x)<div>{{ $x['label'] }}: {{ $rp($x['real']) }} dari {{ $rp($x['target']) }}<div class="mt-1.5 h-3 min-w-0.5 rounded-full bg-gray-400/50" style="width:{{ $x['target']/$maks*100 }}%"></div><div class="mt-1 h-3 min-w-0.5 rounded-full bg-orange-400" style="width:{{ max(0,$x['real'])/$maks*100 }}%"></div></div>@endforeach</div>

@elseif ($p === 'ro')
<form id="ro" class="grid gap-4 max-w-xl rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-5 mb-6" method="post" action="{{ $u('s/ro') }}">@csrf
<p class="m-0">Tanggal: {{ now('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
<label>Warehouse<select name="warehouse" required><option value="">Pilih warehouse</option>{{ $opsi($daftar($warehouse)) }}</select></label>
<label>Varian produk<select id="pv" required><option value="">Pilih varian</option>{{ $opsi($daftar($varian)) }}</select></label>
<label>Customer<input id="cari" type="search" placeholder="Cari nama customer"><select name="kode_customer" id="pc" required><option value="">Pilih customer</option>@foreach ($customer as $c)<option value="{{ $c->kode }}" data-v="{{ json_encode($boleh[$c->kode]) }}" data-a="{{ $c->alamat ?? $c->area }}">{{ $c->nama }}</option>@endforeach</select></label>
<p class="m-0">Alamat: <span id="alamat">-</span></p>
<div id="baris" class="grid gap-3"></div>
<button type="button" id="tambah">Tambah pesanan</button>
<p class="m-0 text-xl font-extrabold">Total <span id="total">Rp 0</span></p>
<button>Kirim RO</button>
</form>
<template id="pola"><div class="grid grid-cols-2 gap-3 rounded-xl border-2 border-solid border-gray-400 p-3"><select data-n="kode" class="col-span-2" required><option value="">Pilih produk</option>@foreach ($barang as $b)<option value="{{ $b->kode }}" data-v="{{ $b->varian }}">{{ $b->nama }}</option>@endforeach</select><input data-n="qty" type="number" step="any" min="0.01" placeholder="Jumlah" required><input data-n="harga" type="number" step="any" min="1" placeholder="Harga satuan" required><span></span><button type="button">Hapus</button></div></template>
<script>
{
    let no = 0;
    const rp = v => 'Rp ' + v.toLocaleString('id-ID');
    const hitung = () => {
        let t = 0;
        [...baris.children].forEach(d => { const [q, h] = d.querySelectorAll('input'); const n = q.value * h.value; t += n; d.querySelector('span').textContent = rp(n); });
        total.textContent = rp(t);
    };
    const saring = () => {
        const cocok = o => !o.value || (JSON.parse(o.dataset.v).includes(pv.value) && o.text.toLowerCase().includes(cari.value.toLowerCase()));
        [...pc.options].forEach(o => o.hidden = o.disabled = !cocok(o));
        if (pc.selectedOptions[0].disabled) pc.value = '';
        alamat.textContent = pc.selectedOptions[0].dataset.a || '-';
        baris.querySelectorAll('select').forEach(s => { [...s.options].forEach(o => o.hidden = o.disabled = !!o.value && o.dataset.v !== pv.value); if (s.selectedOptions[0].disabled) s.value = ''; });
    };
    tambah.onclick = () => {
        const d = pola.content.firstElementChild.cloneNode(true);
        d.querySelectorAll('[data-n]').forEach(e => e.name = `item[${no}][${e.dataset.n}]`);
        no++;
        d.querySelector('button').onclick = () => { d.remove(); hitung(); };
        baris.append(d); saring();
    };
    pv.onchange = pc.onchange = cari.oninput = saring;
    ro.oninput = hitung;
    ro.onsubmit = e => { if (!baris.children.length) { e.preventDefault(); tambah.click(); } };
    tambah.click();
}
</script>
<div class="flex flex-wrap gap-3 mb-4">@foreach ($data->groupBy('varian') as $nv => $g)<span class="rounded-full bg-lime-300 text-[#17122b] px-4 py-2 font-extrabold">{{ $nv }}: {{ +$g->sum('qty') }}</span>@endforeach</div>
<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto"><table><tr><th>No RO<th>Tanggal<th>Customer<th>Warehouse<th>Barang<th>Varian<th>Qty<th>Harga<th>Status<th>Surat jalan</tr>
@forelse ($data->sortBy('varian') as $x)<tr><td>{{ $x->no_ro }}<td>{{ $x->tanggal }}<td>{{ $x->nama_customer }}<td>{{ $x->warehouse }}<td>{{ $x->barang }}<td>{{ $x->varian }}<td>{{ +$x->qty }}<td>{{ $rp($x->harga) }}<td>{{ $x->status }}<td>@if ($x->status === 'Dikirim')<a href="{{ $u('s/sj/'.$x->no_ro) }}">{{ $x->no_sj }}</a>@else - @endif</tr>@empty<tr><td colspan="10">Belum ada RO.</tr>@endforelse</table></div>

@elseif ($p === 'customer')
<input type="search" class="mb-4" placeholder="Cari nama atau area" oninput="document.querySelectorAll('main form').forEach(f => f.style.display = f.textContent.toLowerCase().includes(this.value.toLowerCase()) ? '' : 'none')">
@forelse ($customer as $c)<form class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto grid grid-cols-[repeat(auto-fit,minmax(min(100%,200px),1fr))] items-end gap-x-5 gap-y-4 [&>b]:col-span-full [&>table]:col-span-full [&>div]:col-span-full" method="post" action="{{ $u('s/customer/'.rawurlencode($c->kode)) }}">@csrf<b>{{ $c->nama }}</b> {{ $c->area }}<div>@foreach ($varian as $v)<label class="inline-flex items-center gap-2 mr-2 mt-2 rounded-full border-2 border-solid border-gray-400 px-4 py-2 has-checked:bg-lime-300 has-checked:text-[#17122b]"><input class="size-5 w-5! m-0 accent-[#17122b]" type="checkbox" name="varian[]" value="{{ $v }}" @checked(($pilih[$c->kode] ?? collect())->contains('varian', $v))>{{ $v }}</label> @endforeach</div><button>Simpan produk</button></form>@empty<p>Belum ada customer. Minta Admin Sales menautkannya.</p>@endforelse

@elseif ($p === 'pembayaran')
<form class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto grid grid-cols-[repeat(auto-fit,minmax(min(100%,200px),1fr))] items-end gap-x-5 gap-y-4 [&>b]:col-span-full [&>table]:col-span-full [&>div]:col-span-full" method="post" enctype="multipart/form-data" action="{{ $u('s/pembayaran') }}">@csrf
<select name="faktur_id" required><option value="">Pilih faktur</option>{{ $opsi($faktur->where('sisa','>',0)->mapWithKeys(fn ($f) => [$f->id => "$f->nomor $f->nama_customer, sisa ".$rp($f->sisa)])) }}</select>
<input type="date" name="tanggal" value="{{ now('Asia/Jakarta')->toDateString() }}" required><input type="number" step="any" name="nominal" placeholder="Nominal" required><select name="metode">{{ $opsi($daftar(['Tunai','Transfer','Giro'])) }}</select><input type="file" name="bukti" accept="image/*,.pdf" aria-label="Bukti bayar"><button>Catat pembayaran</button></form>
<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto"><table><tr><th>Tanggal<th>Faktur<th>Nominal<th>Metode<th>Status<th>Bukti</tr>@foreach ($data as $x)<tr><td>{{ $x->tanggal }}<td>{{ $faktur->firstWhere('id',$x->faktur_id)?->nomor }}<td>{{ $rp($x->nominal) }}<td>{{ $x->metode }}<td>{{ $x->status }}<td>@if ($x->bukti)<a href="{{ $u('s-bukti/'.$x->id) }}">Lihat</a>@endif</tr>@endforeach</table></div>

@elseif ($p === 'retur')
<form class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto grid grid-cols-[repeat(auto-fit,minmax(min(100%,200px),1fr))] items-end gap-x-5 gap-y-4 [&>b]:col-span-full [&>table]:col-span-full [&>div]:col-span-full" method="post" action="{{ $u('s/retur') }}">@csrf
<select name="item_id" required><option value="">Pilih barang di faktur</option>{{ $opsi($item->mapWithKeys(fn ($i) => [$i->id => $faktur->firstWhere('id',$i->faktur_id)->nomor." $i->nama ($i->varian) x".+$i->qty])) }}</select>
<input type="number" step="any" name="qty" placeholder="Jumlah" required><input name="alasan" placeholder="Alasan retur" required><button>Ajukan retur</button></form>
<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto"><table><tr><th>Tanggal<th>Barang<th>Varian<th>Qty<th>Alasan<th>Status</tr>@foreach ($data as $x)<tr><td>{{ $x->tanggal }}<td>{{ $x->barang }}<td>{{ $x->varian }}<td>{{ +$x->qty }}<td>{{ $x->alasan }}<td>{{ $x->status }}</tr>@endforeach</table></div>

@elseif ($p === 'target')
<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto"><table><tr><th>Periode<th>Area<th>Varian<th>Target<th>Realisasi<th>Capaian</tr>@foreach ($data as $t)<tr><td>{{ $t->mulai }} s.d. {{ $t->selesai }}<td>{{ $t->area ?? 'Semua' }}<td>{{ $t->varian ?? 'Semua' }}<td>{{ $rp($t->nilai) }}<td>{{ $rp($t->real) }}<td><progress max="{{ $t->nilai }}" value="{{ $t->real }}"></progress> {{ $t->nilai > 0 ? round($t->real/$t->nilai*100) : 0 }}%</tr>@endforeach</table></div>

@elseif ($p === 'faktur')
<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto"><table><tr><th>Nomor<th>Tanggal<th>Customer<th>Barang dan varian<th>Total<th>Status<th>Surat jalan</tr>
@php $isi = \Illuminate\Support\Facades\DB::table('ksp_faktur_item')->whereIn('faktur_id',$faktur->pluck('id'))->get()->groupBy('faktur_id'); $sj = \Illuminate\Support\Facades\DB::table('ksp_ro')->whereIn('faktur_id',$faktur->pluck('id'))->pluck('no_sj','faktur_id'); @endphp
@foreach ($faktur as $f)<tr><td><a href="{{ $u('faktur/'.$f->id) }}">{{ $f->nomor }}</a><td>{{ $f->tanggal }}<td>{{ $f->nama_customer }}<td>@foreach ($isi[$f->id] ?? [] as $i){{ $i->nama }} [{{ $i->varian }}] x{{ +$i->qty }}<br>@endforeach<td>{{ $rp($f->total) }}<td>{{ $f->sisa > 0 ? 'Belum lunas' : 'Lunas' }}<td>{{ $sj[$f->id] ?? '-' }} {{ $f->warehouse }}</tr>@endforeach</table></div>

@elseif ($p === 'piutang')
<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto"><table><tr><th>Customer<th>Tagihan<th>Terbayar<th>Sisa<th>Jatuh tempo terdekat<th>Umur tertua</tr>
@foreach ($faktur->groupBy('kode_customer') as $g)@php $buka = $g->where('sisa','>',0); @endphp<tr><td>{{ $g->first()->nama_customer }}<td>{{ $rp($g->sum('total')) }}<td>{{ $rp($g->sum('terbayar')) }}<td>{{ $rp($g->sum('sisa')) }}<td>{{ $buka->min('jatuh_tempo') ?? '-' }}<td>{{ $buka->isEmpty() ? '-' : (int) abs(now()->diffInDays($buka->min('tanggal'))).' hari' }}</tr>@endforeach</table></div>

@elseif ($p === 'penjualan')
<div class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto">Total <b>{{ $rp($data->sum(fn ($x) => $x->qty * $x->harga)) }}</b><table><tr><th>Tanggal<th>Faktur<th>Toko<th>Area<th>Warehouse<th>Barang<th>Varian<th>Qty<th>Subtotal</tr>@foreach ($data as $x)<tr><td>{{ $x->tanggal }}<td>{{ $x->nomor }}<td>{{ $x->nama_customer }}<td>{{ $x->area }}<td>{{ $x->warehouse }}<td>{{ $x->nama }}<td>{{ $x->varian }}<td>{{ +$x->qty }}<td>{{ $rp($x->qty*$x->harga) }}</tr>@endforeach</table></div>

@elseif ($p === 'akun')
@php $a = auth()->user(); @endphp
<form method="post" enctype="multipart/form-data" action="{{ $u('akun-saya') }}" class="max-w-xl mx-auto grid gap-4 rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-5">@csrf
<div class="text-center">
<img id="pratinjau" alt="Foto profil" @if ($a->foto) src="{{ $u('akun-saya') }}?foto={{ md5($a->foto) }}" @else hidden @endif class="mx-auto size-32 rounded-full object-cover border-4 border-solid border-lime-300">
<p class="m-0 font-extrabold text-xl">{{ $a->name }}</p><p class="m-0 opacity-60">{{ $a->role === 'sales' ? 'Sales' : 'Admin' }}</p></div>
<label>Ganti foto (JPG, PNG, atau WEBP, maksimal 2 MB)<input type="file" name="foto" accept="image/jpeg,image/png,image/webp" onchange="if(this.files[0]){pratinjau.src=URL.createObjectURL(this.files[0]);pratinjau.hidden=false}"></label>
<label>Nama<input name="name" value="{{ old('name', $a->name) }}" required></label>
<label>Email<input type="email" name="email" value="{{ old('email', $a->email) }}" required></label>
<h3 class="m-0">Pengaturan kata sandi</h3>
<label>Kata sandi lama (wajib jika mengganti email atau sandi)<input type="password" name="password_lama" autocomplete="current-password"></label>
<label>Kata sandi baru<input type="password" name="password" autocomplete="new-password"></label>
<label>Ulangi kata sandi baru<input type="password" name="password_confirmation" autocomplete="new-password"></label>
<button>Simpan perubahan</button></form>

@elseif ($p === 'warehouse')
<form class="mb-4"><select name="warehouse" onchange="this.form.submit()"><option value="">Semua warehouse</option>{{ $opsi($daftar($warehouse), request('warehouse')) }}</select></form>
<div class="rounded-2xl bg-(--card) p-5"><table><tr><th>Warehouse<th>Produk<th>Varian<th>Stok</tr>@foreach ($data as $x)<tr><td>{{ $x->warehouse }}<td>{{ $x->nama }}<td>{{ $x->varian }}<td>{{ +$x->stok }}</tr>@endforeach</table></div>

@elseif ($p === 'varian')
<form class="mb-4"><select name="customer" onchange="this.form.submit()"><option value="">Semua toko</option>{{ $opsi($customer->pluck('nama','kode'), request('customer')) }}</select></form>
<div class="rounded-2xl bg-(--card) p-5"><table><tr><th>Varian<th>Produk<th>Kode</tr>@foreach ($data as $x)<tr><td>{{ $x->varian }}<td>{{ $x->nama }}<td>{{ $x->kode }}</tr>@endforeach</table></div>

@elseif ($p === 'rekap')
<form class="flex flex-wrap gap-4 mb-4"><label>Dari<input type="date" name="dari" value="{{ request('dari') }}"></label><label>Sampai<input type="date" name="sampai" value="{{ request('sampai') }}"></label><button>Terapkan</button></form>
<div class="rounded-2xl bg-(--card) p-5"><table><tr><th>Sales<th>Varian<th>Area<th>Qty<th>Nilai</tr>@foreach ($data as $x)<tr><td>{{ $x->sales ?? 'Tanpa sales' }}<td>{{ $x->varian }}<td>{{ $x->area }}<td>{{ +$x->qty }}<td>{{ $rp($x->nilai) }}</tr>@endforeach</table></div>

@elseif ($p === 'sj')
<style>@media print{aside,footer,button,#kepala,#tema,#notif{display:none!important}.page{margin:0!important}}</style>
<div class="rounded-2xl bg-(--card) p-5"><p>PT KIRANA SEMESTA PANGAN<br>No. {{ $data[0]->no_sj }}<br>Tanggal RO: {{ $data[0]->tanggal }}<br>Kepada: {{ $data[0]->nama_customer }}<br>Warehouse: {{ $data[0]->warehouse }}</p>
<table><tr><th>Barang<th>Varian produk<th>Jumlah</tr>@foreach ($data as $x)<tr><td>{{ $x->barang }}<td>{{ $x->varian }}<td>{{ +$x->qty }}</tr>@endforeach</table><p class="mt-16">Pengirim ____________ &nbsp; Penerima ____________</p></div>
<button type="button" onclick="print()">Cetak</button>

@elseif ($p === 'supplier')
<div class="rounded-2xl bg-(--card) p-5"><form id="sp" method="post" action="{{ $u('supplier') }}">@csrf</form><table><thead><tr><th>Kode<th>Nama<th>Alamat<th>Telp</tr></thead><tbody>@foreach ($data as $x)<tr><td>{{ $x->kode }}<td>{{ $x->nama }}<td>{{ $x->alamat }}<td>{{ $x->telp }}</tr>@endforeach</tbody>
<tfoot><tr><td><input form="sp" name="kode" placeholder="Kode" required><td><input form="sp" name="nama" placeholder="Nama" required><td><input form="sp" name="alamat" placeholder="Alamat"><td><input form="sp" name="telp" placeholder="Telp"><button form="sp">Tambah</button></tr></tfoot></table></div>

@elseif ($p === 'kelolatarget')
<p class="rounded-2xl bg-sky-300 text-[#17122b] p-5 text-xl font-extrabold">Total target {{ $tahun }}: {{ $rp($data->sum('nilai')) }}</p>
<form class="flex flex-wrap gap-4 mb-6" method="post" action="{{ $u('target-sales') }}">@csrf<select name="user_id" required><option value="">Pilih sales</option>{{ $opsi($sales) }}</select><label>Mulai<input type="date" name="mulai" required></label><label>Selesai<input type="date" name="selesai" required></label><input name="area" placeholder="Area (opsional)"><input name="varian" placeholder="Varian (opsional)"><input type="number" name="nilai" placeholder="Nilai target" required><button>Tambah</button></form>
<form class="mb-3"><input type="number" name="tahun" value="{{ $tahun }}" aria-label="Tahun"><button>Tampilkan tahun</button></form>
<div class="rounded-2xl bg-(--card) p-5"><table><tr><th>Sales<th>Periode<th>Area<th>Varian<th>Target</tr>@foreach ($data as $x)<tr><td>{{ $x->name }}<td>{{ $x->mulai }} s.d. {{ $x->selesai }}<td>{{ $x->area ?? 'Semua' }}<td>{{ $x->varian ?? 'Semua' }}<td>{{ $rp($x->nilai) }}</tr>@endforeach</table></div>

@else
<h3>Request order</h3>
@foreach ($ro as $no => $g)<form class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto grid grid-cols-[repeat(auto-fit,minmax(min(100%,200px),1fr))] items-end gap-x-5 gap-y-4 [&>b]:col-span-full [&>table]:col-span-full [&>div]:col-span-full" method="post" action="{{ $u('verifikasi/ro') }}">@csrf<b>{{ $no }}</b> {{ $g[0]->nama_customer }}, {{ $g[0]->warehouse }}
<table><tr><th>Barang<th>Varian<th>Qty</tr>@foreach ($g as $x)<tr><td>{{ $x->barang }}<input type="hidden" name="id[]" value="{{ $x->id }}"><td>{{ $x->varian }}<td>{{ +$x->qty }}</tr>@endforeach</table>
<input name="no_sj" placeholder="No. surat jalan"><input name="nomor" placeholder="No. faktur"><button name="aksi" value="Dikirim">Kirim</button><button name="aksi" value="Ditolak">Tolak</button></form>@endforeach
@foreach (['pembayaran'=>$bayar,'retur'=>$retur] as $j => $list)<h3>{{ ucfirst($j) }}</h3>@foreach ($list as $x)<form class="rounded-2xl border-2 border-solid border-[#17122b] bg-(--card) p-4 md:p-6 mb-6 overflow-x-auto grid grid-cols-[repeat(auto-fit,minmax(min(100%,200px),1fr))] items-end gap-x-5 gap-y-4 [&>b]:col-span-full [&>table]:col-span-full [&>div]:col-span-full" method="post" action="{{ $u("verifikasi/$j/$x->id") }}">@csrf Faktur #{{ $x->faktur_id }}, {{ $j === 'retur' ? "$x->barang x".+$x->qty.", $x->alasan" : $rp($x->nominal).' '.$x->metode }} @if ($j === 'pembayaran' && $x->bukti)<a href="{{ $u('s-bukti/'.$x->id) }}">Bukti</a>@endif <button name="status" value="Disetujui">Setujui</button><button name="status" value="Ditolak">Tolak</button></form>@endforeach @endforeach
@endif
</main>
<script>
document.querySelectorAll('.pt table').forEach(t => {
    const judul = [...t.rows[0].cells].map(c => c.textContent.trim());
    if (t.rows.length === 1) t.insertAdjacentHTML('afterend', '<p>Belum ada data untuk ditampilkan.</p>');
    [...t.rows].slice(1).forEach(r => [...r.cells].forEach((c, i) => {
        if (c.colSpan > 1) return;
        c.dataset.l = judul[i];
        // satu pembungkus agar isi sel tidak terpecah di tampilan HP
        const isi = document.createElement('span');
        isi.append(...c.childNodes); c.append(isi);
        if (judul[i] === 'Status') {
            const s = isi.textContent.trim();
            isi.className = 'rounded-full px-3 font-extrabold text-[#17122b] ' + (['Disetujui', 'Dikirim', 'Selesai', 'Lunas'].includes(s) ? 'bg-lime-300' : s === 'Ditolak' ? 'bg-pink-300' : 'bg-orange-200');
        }
    }));
});
{
    const tutup = 'max-[800px]:[&>:not(.tombol-menu)]:hidden';
    const sisi = document.querySelector('aside'), t = document.createElement('button');
    t.type = 'button'; t.className = 'tombol-menu hidden max-[800px]:block w-full mb-2'; t.textContent = 'Menu'; t.setAttribute('aria-expanded', 'false');
    t.onclick = () => t.setAttribute('aria-expanded', !sisi.classList.toggle(tutup));
    sisi.prepend(t); sisi.classList.add(tutup);
}
</script>
@endsection
