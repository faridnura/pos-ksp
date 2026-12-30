@extends('posksp.layout')
@section('title', 'Sales - POS KSP')
@section('content')
@php
    $db = fn ($t) => \Illuminate\Support\Facades\DB::table($t);
    $customer = \App\Support\Sales::customer()->get()->keyBy('kode');
    $tagihan = $db('ksp_piutang')->get()
        ->each(fn ($p) => $p->total = $p->lancar + $p->macet + $p->pinjaman)
        ->where('total', '>', 0)
        ->filter(fn ($p) => ! \App\Support\Sales::aktif() || $customer->has($p->kode))
        ->sortBy([['macet', 'desc'], ['total', 'desc']]);
    $limit = (float) $db('ksp_limit')->orderByDesc('tanggal')->value('limit_piutang');
    $rp = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
@endphp
<main>
<h1>Ayo jemput cuan 🛵</h1>

<section class="c full"><h2>📋 Tagihan customer</h2>
@if ($tagihan->isEmpty())
    <p>Belum ada piutang. Isi dulu di <a href="{{ url('posksp/customer-saldo-piutang') }}">Saldo Piutang</a>.</p>
@else
    <input type="search" data-t="tagih" placeholder="Cari customer" aria-label="Cari customer">
    <div class="scroll"><table id="tagih">
        <thead><tr><th>Customer</th><th>Total</th><th>Macet</th><th>Jatuh tempo</th><th></th></tr></thead>
        <tbody>
        @foreach ($tagihan as $p)
            @php $pesan = "Halo {$p->nama}, kami ingin mengingatkan tagihan sebesar {$rp($p->total)}. Mohon info jadwal pembayarannya. Terima kasih."; @endphp
            <tr><td>{{ $p->nama }}</td><td>{{ $rp($p->total) }}</td><td>{{ $p->macet > 0 ? '🔴 ' . $rp($p->macet) : '-' }}</td>
                <td>{{ $customer[$p->kode]->jatuh_tempo ?? '-' }}</td>
                <td><a href="https://wa.me/?text={{ rawurlencode($pesan) }}" target="_blank" rel="noopener">Tagih via WA 💬</a></td></tr>
        @endforeach
        </tbody>
    </table></div>
@endif
</section>

<section class="c full"><h2>🚦 Cek limit sebelum bikin faktur</h2>
    <label>Customer
        <select id="siapa" style="display:block;width:100%;padding:10px;border-radius:14px;font:inherit">
            <option value="0">Customer tanpa piutang</option>
            @foreach ($tagihan as $p)<option value="{{ $p->total }}">{{ $p->nama }} ({{ $rp($p->total) }})</option>@endforeach
        </select>
    </label>
    <label>Limit piutang (Rp)<input id="batas" type="number" min="0" value="{{ (int) $limit }}"></label>
    <label>Nilai faktur baru (Rp)<input id="faktur" type="number" min="0" value="0"></label>
    <div class="num" id="vonis" role="status" style="font-size:24px;font-weight:800"></div>
</section>
</main>
<script>
(() => {
    const cek = () => {
        if (!+batas.value) { vonis.textContent = 'Isi limit piutang dulu.'; return; }
        const sisa = batas.value - siapa.value - faktur.value;
        const rp = 'Rp ' + Math.abs(sisa).toLocaleString('id-ID');
        vonis.textContent = sisa >= 0 ? '🟢 Aman, sisa limit ' + rp : '🔴 Lewat limit ' + rp;
    };
    [siapa, batas, faktur].forEach(e => e.oninput = cek);
    cek();
})();
</script>
@endsection
