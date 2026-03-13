@extends('layouts.app')
@section('title','Edit Album')
@section('content')
<div class="bc">
  <a href="{{ route('albums.index') }}">Album</a><span>›</span>
  <a href="{{ route('albums.show', $album) }}">{{ $album->name }}</a><span>›</span><span>Edit</span>
</div>
<div class="page-sm">
<div class="card">
  <h2 class="card-title">Edit Album</h2>
  <p class="card-sub">Perbarui nama atau deskripsi album</p>
  <form method="POST" action="{{ route('albums.update', $album) }}">
    @csrf
    @method('PUT')
    <div class="fg">
      <label for="name">Nama Album *</label>
      <input id="name" type="text" name="name" value="{{ old('name', $album->name) }}" autofocus>
      @error('name')<p class="ferr">{{ $message }}</p>@enderror
    </div>
    <div class="fg">
      <label for="desc">Deskripsi</label>
      <textarea id="desc" name="description">{{ old('description', $album->description) }}</textarea>
    </div>
    <div style="display:flex;gap:.65rem;margin-top:1.3rem">
      <button type="submit" class="btn btn-pri" style="flex:1;justify-content:center">💾 Simpan</button>
      <a href="{{ route('albums.show', $album) }}" class="btn btn-sec">Batal</a>
    </div>
  </form>
</div>
</div>
@endsection
