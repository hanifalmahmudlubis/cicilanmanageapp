@extends('layouts.app', ['title' => 'Masuk'])
@section('content')
<div style="max-width:420px">
    <h1>Masuk</h1>
    <p class="sub">Catat cicilan dan simpan bukti bayarnya di satu tempat.</p>
    <form method="POST" action="{{ url('/login') }}" class="sheet" style="margin-top:24px; display:grid; gap:14px">
        @csrf
        <div><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
        <div><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
        <label class="row" style="font-weight:400"><input type="checkbox" name="remember" style="width:auto"> Ingat saya</label>
        <button class="btn">Masuk</button>
    </form>
    <p class="hint" style="margin-top:16px">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
