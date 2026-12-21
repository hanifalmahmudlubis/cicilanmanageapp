@extends('layouts.app', ['title' => 'Daftar'])
@section('content')
<div style="max-width:420px">
    <h1>Buat akun</h1>
    <p class="sub">Data cicilan dan bukti hanya bisa dilihat oleh akun kamu.</p>
    <form method="POST" action="{{ url('/register') }}" class="sheet" style="margin-top:24px; display:grid; gap:14px">
        @csrf
        <div><label for="name">Nama</label><input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"></div>
        <div><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <div><label for="password">Password</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"><span class="hint">Minimal 8 karakter.</span></div>
        <div><label for="password_confirmation">Ulangi password</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
        <button class="btn">Buat akun</button>
    </form>
    <p class="hint" style="margin-top:16px">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
