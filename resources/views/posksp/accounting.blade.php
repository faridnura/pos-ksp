@extends('posksp.layout')
@section('title', 'Accounting - POS KSP')
@section('content')
@php
    // Angka CONTOH dalam juta rupiah. Ganti dengan query jurnal jika sudah ada.
    $bulan = ['Jul' => [820, 610], 'Agt' => [905, 700], 'Sep' => [760, 790], 'Okt' => [980, 720], 'Nov' => [1040, 760], 'Des' => [1210, 850]];
    $biaya = ['Pembelian barang' => 62, 'Gaji' => 21, 'Ongkir & bensin' => 11, 'Lain-lain' => 6];
    [$masuk, $keluar] = end($bulan);
    // Judul mengikuti laba bulan terakhir dibanding bulan sebelumnya
    $laba = $masuk - $keluar;
    [$mLalu, $kLalu] = array_values($bulan)[count($bulan) - 2];
    $judul = match (true) {
        $laba < 0 => ['Dompet koperasi', 'lagi nangis 😭'],
        $laba == 0 => ['Dompet koperasi', 'impas, hmm 😐'],
        $laba < $mLalu - $kLalu => ['Masih untung,', 'tapi turun 😅'],
        default => ['Dompet koperasi', 'lagi senyum 😎'],
    };
    $maks = max(array_merge(...array_values($bulan)));
    // Piutang dan hutang diambil dari database
    $piutang = (float) \Illuminate\Support\Facades\DB::table('ksp_piutang')->selectRaw('sum(lancar + macet + pinjaman) t')->value('t');
    $hutang = (float) \Illuminate\Support\Facades\DB::table('ksp_hutang')->sum('jumlah');
    $rp = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
@endphp
<style>
.hero{grid-column:1/-1;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px}
.hero h1{margin:8px 0;font-size:clamp(38px,6vw,68px)}
.li{background:var(--li);color:#17122b}
.num{font-size:clamp(30px,4vw,44px);font-weight:800}
.bars{display:flex;gap:12px;align-items:flex-end;height:230px}
.bars div{flex:1;display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:center;gap:3px;height:100%;align-content:flex-end}
.bars i{width:40%;max-width:26px;border:2px solid #17122b;border-radius:12px 12px 3px 3px;background:var(--li);transform-origin:bottom;animation:grow .9s cubic-bezier(.2,1.6,.4,1) both}
.bars i+i{background:var(--pk)}
.bars span{width:100%;text-align:center;font-size:13px}
@keyframes grow{from{scale:1 0}}
.track{height:18px;border:2px solid #17122b;border-radius:99px;overflow:hidden;margin:4px 0 14px;background:#fff}
.track b{display:block;height:100%;background:var(--or);animation:slide 1.2s both}
@keyframes slide{from{width:0}}
#cap{display:inline-block;margin-left:16px;border:5px double #d81e4a;color:#d81e4a;background:#fff;border-radius:12px;padding:4px 18px;font-size:30px;font-weight:800;rotate:-12deg;animation:stamp .45s cubic-bezier(.3,1.8,.5,1)}
@keyframes stamp{from{scale:4;opacity:0}}
.fly{position:fixed;font-size:28px;pointer-events:none;z-index:20}
@media print{aside,footer,button,#notif,.fly{display:none!important}.page{margin:0!important}.c{opacity:1!important;scale:1!important;break-inside:avoid}*{animation:none!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}}
</style>
<main>
<div class="hero">
    <h1>{{ $judul[0] }}<br>{{ $judul[1] }}</h1>
</div>

<section class="c li"><h2>💰 Uang masuk</h2><div class="num">Rp <span data-n="{{ $masuk }}">{{ number_format($masuk, 0, ',', '.') }}</span> jt</div>Desember, angka contoh</section>
<section class="c pk"><h2>🧾 Uang keluar</h2><div class="num">Rp <span data-n="{{ $keluar }}">{{ number_format($keluar, 0, ',', '.') }}</span> jt</div>Desember, angka contoh</section>
<section class="c or"><h2>✨ Laba</h2><div class="num">Rp <span data-n="{{ $masuk - $keluar }}">{{ number_format($masuk - $keluar, 0, ',', '.') }}</span> jt</div>Desember, angka contoh</section>

<section class="c wide"><h2>📊 Arus kas 6 bulan</h2>
    <div class="bars">
    @foreach ($bulan as $nama => [$m, $k])
        <div><i style="height:{{ $m / $maks * 85 }}%" title="Masuk Rp {{ $m }} jt"></i><i style="height:{{ $k / $maks * 85 }}%" title="Keluar Rp {{ $k }} jt"></i><span>{{ $nama }}</span></div>
    @endforeach
    </div>
    <small>Hijau: masuk. Pink: keluar. Angka contoh.</small>
</section>
<section class="c"><h2>🍕 Uang lari ke mana?</h2>
    @foreach ($biaya as $nama => $persen)
        <div>{{ $nama }} <b>{{ $persen }}%</b></div><div class="track"><b style="width:{{ $persen }}%"></b></div>
    @endforeach
    <small>Angka contoh.</small>
</section>

<section class="c bl"><h2>📥 Piutang</h2><div class="num">{{ $rp($piutang) }}</div>{{ $piutang > 0 ? 'Yuk ditagih, dengan senyuman.' : 'Belum ada piutang tercatat.' }}</section>
<section class="c"><h2>📤 Hutang suplier</h2><div class="num">{{ $rp($hutang) }}</div>{{ $hutang > 0 ? 'Jangan lupa jatuh temponya.' : 'Belum ada hutang tercatat.' }}</section>
<section class="c"><h2>⚡ Jalan pintas</h2>
    <p><a href="{{ url('posksp/mapping-coa') }}">Mapping COA</a></p>
    <p><a href="{{ url('posksp/customer-saldo-piutang') }}">Saldo piutang</a></p>
    <p><a href="{{ url('posksp/supplier-saldo-hutang') }}">Saldo hutang</a></p>
</section>

<section class="c full" style="text-align:center"><h2>Sudah cek semuanya?</h2><button id="tutup" type="button">Stempel “beres” 🔨</button><span id="hasil" role="status"></span>
    <div id="kirim" hidden style="margin-top:18px;display:flex;flex-wrap:wrap;gap:12px;justify-content:center">
        <button id="pdf" type="button">Export PDF 📄</button>
        <button id="xls" type="button">Unduh Excel 📊</button>
        <button id="wa" type="button">Kirim WhatsApp 💬</button>
    </div></section>
</main>
<script>
(() => {
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    function hambur(x, y, isi, n) {
        if (calm) return;
        for (let i = 0; i < n; i++) {
            const d = document.createElement('span');
            d.className = 'fly';
            d.textContent = isi[i % isi.length];
            d.style.left = x + 'px';
            d.style.top = y + 'px';
            document.body.append(d);
            const dx = (Math.random() - .5) * 360, dy = -80 - Math.random() * 180;
            d.animate([
                { transform: 'none' },
                { transform: `translate(${dx / 2}px,${dy}px) rotate(180deg)`, offset: .4 },
                { transform: `translate(${dx}px,260px) rotate(540deg)`, opacity: 0 }
            ], { duration: 1100 + Math.random() * 600 }).onfinish = () => d.remove();
        }
    }
    const tengah = el => { const r = el.getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2]; };
    const laba = @json($laba);
    setTimeout(() => beritahu(laba > 0 ? 'Bulan ini untung Rp ' + laba.toLocaleString('id-ID') + ' jt (angka contoh).'
        : laba < 0 ? 'Bulan ini rugi Rp ' + Math.abs(laba).toLocaleString('id-ID') + ' jt (angka contoh).'
        : 'Bulan ini impas (angka contoh).'), 600);
    if (@json($piutang) > 0) setTimeout(() => beritahu('Ada piutang yang perlu ditagih.'), 1400);
    if (@json($hutang) > 0) setTimeout(() => beritahu('Ada hutang suplier, cek jatuh temponya.'), 2200);
    const arus = @json($bulan), piutang = @json($piutang), hutang = @json($hutang);
    pdf.onclick = () => {
        const jt = v => 'Rp ' + v.toLocaleString('id-ID') + ' jt';
        eksporPdf({
            judul: 'Laporan Accounting',
            info: ['Arus kas masih angka contoh.'],
            tabel: [
                { judul: 'Arus kas 6 bulan', kolom: ['Bulan', 'Masuk', 'Keluar', 'Laba'], baris: Object.entries(arus).map(([b, [m, k]]) => [b, jt(m), jt(k), jt(m - k)]) },
                { judul: 'Pembagian biaya (angka contoh)', kolom: ['Jenis', 'Persen'], baris: Object.entries(@json($biaya)).map(([n, p]) => [n, p + '%']) },
            ],
            ringkas: [['Piutang', 'Rp ' + piutang.toLocaleString('id-ID'), true], ['Hutang suplier', 'Rp ' + hutang.toLocaleString('id-ID'), true]],
        }, 'laporan-accounting');
    };
    xls.onclick = () => {
        const baris = [['Bulan', 'Masuk (juta)', 'Keluar (juta)', 'Laba (juta)'],
            ...Object.entries(arus).map(([b, [m, k]]) => [b, m, k, m - k]),
            [], ['Piutang (Rp)', piutang], ['Hutang suplier (Rp)', hutang], ['Catatan', 'Arus kas masih angka contoh']];
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob(['\ufeff' + baris.map(r => r.join(';')).join('\r\n')], { type: 'text/csv;charset=utf-8' }));
        a.download = 'laporan-accounting.csv';
        a.click();
        URL.revokeObjectURL(a.href);
    };
    wa.onclick = () => {
        const [nama, [m, k]] = Object.entries(arus).at(-1);
        const teks = `Laporan ${nama} (angka contoh)\nUang masuk: Rp ${m} jt\nUang keluar: Rp ${k} jt\nLaba: Rp ${m - k} jt\nPiutang: Rp ${piutang.toLocaleString('id-ID')}\nHutang suplier: Rp ${hutang.toLocaleString('id-ID')}`;
        open('https://wa.me/?text=' + encodeURIComponent(teks), '_blank', 'noopener');
    };
    tutup.onclick = () => {
        kirim.hidden = false;
        hasil.innerHTML = '<span id="cap">BERES!</span>';
        beritahu('Mantap, waktunya ngopi ☕');
        hambur(...tengah(tutup), ['🎉', '⭐', '🪙'], 30);
    };
})();
</script>
@endsection
