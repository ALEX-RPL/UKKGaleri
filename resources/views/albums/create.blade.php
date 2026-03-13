@extends('layouts.app')
@section('title','Buat Album')
@section('content')
<div class="bc">
  <a href="{{ route('albums.index') }}">Album</a><span>›</span><span>Buat Album</span>
</div>
<div class="page-sm">
<div class="card">
  <p style="font-size:1.75rem;margin-bottom:.55rem;line-height:1">📂</p>
  <h2 class="card-title">Buat Album Baru</h2>
  <p class="card-sub">Kelola foto berdasarkan tema atau acara</p>
  <form method="POST" action="{{ route('albums.store') }}">
    @csrf
    <div class="fg">
      <label for="name">Nama Album *</label>
      <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Liburan Bali 2024" autofocus>
      @error('name')<p class="ferr">{{ $message }}</p>@enderror
    </div>
    <div class="fg">
      <label for="desc">Deskripsi (opsional)</label>
      <textarea id="desc" name="description" placeholder="Ceritakan tentang album ini...">{{ old('description') }}</textarea>
    </div>
    <div style="display:flex;gap:.65rem;margin-top:1.3rem">
      <button type="submit" class="btn btn-pri" style="flex:1;justify-content:center">✨ Buat Album</button>
      <a href="{{ route('albums.index') }}" class="btn btn-sec">Batal</a>
    </div>
  </form>
</div>
</div>
@endsection
