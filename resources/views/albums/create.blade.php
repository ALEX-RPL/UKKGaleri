@extends('layouts.app')
@section('title','Buat Album')
@section('content')
<div class="bc">
  <a href="{{ route('albums.index') }}">Album</a><span>&rsaquo;</span><span>Buat Album</span>
</div>
<div class="page-sm">
<div class="card">
  <p style="font-size:1.8rem;margin-bottom:.6rem">&#128193;</p>
  <h2 class="card-title">Buat Album Baru</h2>
  <p class="card-sub">Kelola foto berdasarkan tema atau acara</p>
  <form method="POST" action="{{ route('albums.store') }}">
    @csrf
    <div class="fg">
      <label for="name">Nama Album <span style="color:var(--c-red)">*</span></label>
      <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Liburan Bali 2024" autofocus>
      @error('name')<p class="ferr">{{ $message }}</p>@enderror
    </div>
    <div class="fg">
      <label for="desc">Deskripsi (opsional)</label>
      <textarea id="desc" name="description" placeholder="Ceritakan tentang album ini...">{{ old('description') }}</textarea>
    </div>
    <div style="display:flex;gap:.75rem;margin-top:1.4rem">
      <button type="submit" class="btn btn-pri" style="flex:1;justify-content:center">&#10024; Buat Album</button>
      <a href="{{ route('albums.index') }}" class="btn btn-sec">Batal</a>
    </div>
  </form>
</div>
</div>
@endsection
