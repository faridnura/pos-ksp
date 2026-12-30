<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - POS KSP</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('posksp-assets/login.css') }}">
<script>try{const t=localStorage.getItem('tema');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
</head>
<body class="loading">
<main class="box">
<div class="skeleton" aria-hidden="true"><i style="width:50%;height:44px"></i><i style="width:75%"></i><i></i><i></i><i style="border-radius:99px"></i></div>
<form method="POST" action="{{ route('login') }}">
@csrf
<h1>POS KSP</h1>
<p>Masuk dulu, baru cek cuan.</p>
@error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
<label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<label class="check"><input type="checkbox" name="remember"> Ingat saya</label>
<button class="magnet" type="submit">Masuk 🚀</button>
</form>
</main>
<span class="blob magnet" aria-hidden="true" style="left:10%;top:18%;background:#ff8a1f">🛍️</span>
<span class="blob magnet" aria-hidden="true" style="right:12%;top:14%;background:#ff7ac6">💸</span>
<span class="blob magnet" aria-hidden="true" style="right:16%;bottom:14%;background:#6ee7ff">📈</span>
<div id="ring" aria-hidden="true"></div>
<script src="{{ asset('posksp-assets/login.js') }}"></script>
<button id="tema" type="button" style="position:fixed;right:16px;bottom:calc(16px + env(safe-area-inset-bottom,0px));z-index:25;width:auto"></button>
<script>(()=>{
const root=document.documentElement,tombol=document.getElementById('tema');
const gelap=()=>root.dataset.theme?root.dataset.theme==='dark':matchMedia('(prefers-color-scheme: dark)').matches;
const label=()=>tombol.textContent=gelap()?'☀️ Terang':'🌙 Gelap';
tombol.onclick=()=>{root.dataset.theme=gelap()?'light':'dark';try{localStorage.setItem('tema',root.dataset.theme)}catch(e){}label()};
label();
})();</script>
</body>
</html>
