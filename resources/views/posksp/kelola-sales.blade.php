@extends('posksp.layout')
@section('title', 'Kelola Sales - POS KSP')
@section('content')
<main>
<h1>Kelola Sales 🧑‍💼</h1>
@if (session('pesan'))<div class="full t" role="status">{{ session('pesan') }}</div>@endif
@if ($errors->any())<div class="full" role="alert">{{ $errors->first() }}</div>@endif
@foreach ($sales->push(null) as $s)
    @php $a = $s ? ($akses[$s->id] ?? collect()) : collect(); @endphp
    <form class="c full" method="POST" action="{{ url('posksp/kelola-sales' . ($s ? '/' . $s->id : '')) }}">
        @csrf
        <h2>{{ $s ? $s->name . ' (' . $s->email . ')' : 'Tambah sales baru' }}</h2>
        @unless ($s)
            <label>Nama<input name="name" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>Password (minimal 8 karakter)<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
        @endunless
        @foreach (['varian' => $varian, 'area' => $area] as $tipe => $opsi)
            <p><b>{{ ucfirst($tipe) }}:</b>
            @foreach ($opsi as $o)
                <label style="display:inline-block;margin-right:12px"><input type="checkbox" name="{{ $tipe }}[]" value="{{ $o }}" style="display:inline;width:auto" @checked($a->where('tipe', $tipe)->contains('nilai', $o))> {{ $o }}</label>
            @endforeach
            </p>
        @endforeach
        <button type="submit">Simpan 💾</button>
    </form>
@endforeach
</main>
@endsection
