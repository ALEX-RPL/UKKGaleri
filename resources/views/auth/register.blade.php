@extends('layouts.app')
@section('title','Daftar')
@section('content')
<div class="page-sm">
<div class="card">
  <p style="font-size:1.75rem;margin-bottom:.55rem;line-height:1">📸</p>
  <h2 class="card-title">Buat akun baru</h2>
  <p class="card-sub">Bergabung dengan Lensify — simpan &amp; bagikan foto Anda</p>
  <form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="fg">
      <label for="name">Nama Lengkap</label>
      <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama Anda" autocomplete="name" autofocus>
      @error('name')<p class="ferr">{{ $message }}</p>@enderror
    </div>
    <div class="fg">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email">
      @error('email')<p class="ferr">{{ $message }}</p>@enderror
    </div>
    <div class="frow">
      <div class="fg">
        <label for="pw">Password</label>
        <input id="pw" type="password" name="password" placeholder="Min. 8 karakter">
        @error('password')<p class="ferr">{{ $message }}</p>@enderror
      </div>
      <div class="fg">
        <label for="pwc">Konfirmasi</label>
        <input id="pwc" type="password" name="password_confirmation" placeholder="Ulangi">
      </div>
    </div>
    <div style="margin-top:1.3rem">
      <button type="submit" class="btn btn-pri btn-full">Buat Akun Gratis</button>
    </div>
  </form>
  <div class="divider"></div>
  <div class="ffoot">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
</div>
</div>
@endsection
