@extends('posksp.layout')
@section('title', 'Akun Saya - POS KSP')
@section('content')
<main>
<h1>Akun Saya</h1>
<div class="full" style="display:flex;gap:10px;flex-wrap:wrap"><button id="t1" aria-pressed="true">Informasi Akun</button><button id="t2" aria-pressed="false">Ubah Password</button></div>
<section class="c wide" id="info"><h2>👤 Informasi Akun</h2><dl><dt>Nama</dt><dd>{{ optional(auth()->user())->name ?? '-' }}</dd><dt>Email</dt><dd>{{ optional(auth()->user())->email ?? '-' }}</dd><dt>Telp.</dt><dd>{{ optional(auth()->user())->telp ?? '-' }}</dd><dt>Group</dt><dd>{{ optional(auth()->user())->group ?? '-' }}</dd><dt>Jabatan</dt><dd>{{ optional(auth()->user())->jabatan ?? '-' }}</dd><dt>TMT</dt><dd>{{ optional(auth()->user())->tmt ?? '-' }}</dd><dt>Username</dt><dd>{{ optional(auth()->user())->username ?? '-' }}</dd></dl></section>
<section class="c wide" id="pass" hidden><h2>🔒 Ubah Password</h2><label>Password lama<input type="password"></label><label>Password baru<input type="password"></label><label>Ulangi password baru<input type="password"></label><button id="save">Simpan</button><p id="msg" role="status"></p></section>
<section class="c pk" style="text-align:center"><div id="ava">😎</div><label>Ganti foto<input type="file" id="foto" accept="image/*"></label><small>Pratinjau saja, belum diunggah.</small></section>
</main>
@endsection
