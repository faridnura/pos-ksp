@extends('posksp.layout')
@section('title', 'Dashboard - POS KSP')
@section('content')
<main>
<h1>Halo {{ optional(auth()->user())->name ?? 'kamu' }} 👋<br>cek cuan, yuk!</h1>
<section class="c or"><h2>🛍️ Penjualan</h2><div class="n" data-n="{{ $data['penjualan'] }}">{{ number_format($data['penjualan'], 0, ',', '.') }}</div>Total transaksi</section>
<section class="c pk"><h2>🤝 Customer</h2><div class="n" data-n="{{ $data['customer'] }}">{{ number_format($data['customer'], 0, ',', '.') }}</div>Bestie toko kamu</section>
<section class="c bl"><h2>💸 Giro belum cair</h2><div class="n">0</div>Aman, nggak ada yang nyangkut ✨</section>
<section class="c wide"><h2>📈 Penjualan per bulan</h2><div class="scroll"><div class="chart" id="ch"></div></div><small>Oranye: [Seri 1]. Biru: [Seri 2]. Angka perkiraan.</small></section>
<section class="c"><h2>🔥 Paling laku</h2><div id="pr"></div></section>
<section class="c full" style="text-align:center"><h2>Semangat jualannya! 🚀</h2><button id="go">Rayakan 🎉</button></section>
</main>
@endsection
