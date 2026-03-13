@extends('layouts.app')
@section('title','Masuk')
@section('content')
<div class="page-sm">
<div class="card">
  <p style="font-size:1.8rem;margin-bottom:.6rem">&#128075;</p>
  <h2 class="card-title">Selamat datang kembali</h2>
  <p class="card-sub">Masuk ke akun Lensify Anda</p>

  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="fg">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" autofocus>
      @error('email')<p class="ferr">{{ $message }}</p>@enderror
    </div>
    <div class="fg">
      <label for="password">Password</label>
      <input id="password" type="password" name="password" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;" autocomplete="current-password">
      @error('password')<p class="ferr">{{ $message }}</p>@enderror
    </div>
    <div style="margin-top:1.4rem">
      <button type="submit" class="btn btn-pri btn-full">Masuk ke Akun</button>
    </div>
  </form>

  <div class="divider"></div>
  <div class="ffoot">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></div>
</div>
</div>
@endsection
