@extends('layouts.app')
@section('title', 'Edit Foto')
@section('content')

<div class="bc">
    <a href="{{ route('photos.index') }}">Galeri</a>
    <span>&rsaquo;</span>
    <a href="{{ route('photos.show', $photo) }}">{{ $photo->title }}</a>
    <span>&rsaquo;</span>
    <span>Edit</span>
</div>

<div class="page-md">
<div class="card">
    <h2 class="card-title">Edit Foto</h2>
    <p class="card-sub">Perbarui informasi atau ganti gambar</p>

    <div style="border-radius:8px;overflow:hidden;border:1px solid var(--bdr);margin-bottom:1.25rem">
        <img src="{{ $photo->url }}" alt="{{ e($photo->title) }}"
             style="width:100%;max-height:180px;object-fit:cover;display:block">
    </div>

    <form method="POST" action="{{ route('photos.update', $photo) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="fg">
            <label>Ganti Foto (opsional)</label>
            <div class="uz" id="uz" style="padding:1.4rem">
                <input type="file" id="fi" name="photo" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                <p><strong>Klik untuk pilih foto baru</strong> &bull; Maks. 5MB</p>
            </div>
            <div class="prev-wrap" id="pw">
                <img id="pi" src="" alt="Preview">
            </div>
            @error('photo')
                <p class="ferr">{{ $message }}</p>
            @enderror
        </div>

        <div class="fg">
            <label for="title">Judul <span style="color:var(--red)">*</span></label>
            <input id="title" type="text" name="title" value="{{ old('title', $photo->title) }}">
            @error('title')
                <p class="ferr">{{ $message }}</p>
            @enderror
        </div>

        <div class="fg">
            <label for="desc">Deskripsi</label>
            <textarea id="desc" name="description">{{ old('description', $photo->description) }}</textarea>
        </div>

        <div class="fg">
            <label for="alb">Album</label>
            <select id="alb" name="album_id">
                <option value="">— Tanpa Album —</option>
                @foreach($albums as $a)
                    <option value="{{ $a->id }}" {{ old('album_id', $photo->album_id) == $a->id ? 'selected' : '' }}>
                        {{ $a->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="divider"></div>

        <div class="fg">
            <label>Visibilitas</label>
            <div class="tog-row">
                <label class="tog">
                    <input type="checkbox" name="is_public" value="1" id="vc"
                           {{ old('is_public', $photo->is_public) ? 'checked' : '' }}>
                    <span class="tog-t"></span>
                </label>
                <span class="tog-lbl" id="vt">
                    @if(old('is_public', $photo->is_public))
                        <strong>🌍 Publik</strong> — Tampil di Explore, dilihat semua orang
                    @else
                        <strong>🔒 Privat</strong> — Hanya Anda yang bisa lihat
                    @endif
                </span>
            </div>
        </div>

        <div style="display:flex;gap:.75rem;margin-top:1.5rem">
            <button type="submit" class="btn btn-pri" style="flex:1;justify-content:center">
                💾 Simpan Perubahan
            </button>
            <a href="{{ route('photos.show', $photo) }}" class="btn btn-sec">Batal</a>
        </div>
    </form>
</div>
</div>

@push('scripts')
<script>
(function () {
    var fi = document.getElementById('fi');
    var pw = document.getElementById('pw');
    var pi = document.getElementById('pi');
    var vc = document.getElementById('vc');
    var vt = document.getElementById('vt');

    fi.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                pi.src = e.target.result;
                pw.style.display = 'block';
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    vc.addEventListener('change', function () {
        if (this.checked) {
            vt.innerHTML = '<strong>🌍 Publik</strong> — Tampil di Explore, dilihat semua orang';
        } else {
            vt.innerHTML = '<strong>🔒 Privat</strong> — Hanya Anda yang bisa lihat';
        }
    });
}());
</script>
@endpush

@endsection
