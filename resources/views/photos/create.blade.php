@extends('layouts.app')
@section('title', 'Unggah Foto')
@section('content')

    <div class="bc">
        <a href="{{ route('photos.index') }}">Galeri Saya</a>
        <span>&rsaquo;</span><span>Unggah Foto</span>
    </div>

    <div class="page-md">
        <div class="card">
            <h2 class="card-title">Unggah Foto</h2>
            <p class="card-sub">Tambahkan foto baru ke galeri Anda</p>

            <form method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="fg">
                    <label>Pilih Foto <span style="color:var(--c-red)">*</span></label>
                    <div class="uz" id="uz">
                        <input type="file" id="fi" name="photo"
                            accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                        <div class="uz-ico">&#128444;&#65039;</div>
                        <p><strong>Klik atau seret foto ke sini</strong></p>
                        <p style="margin-top:.25rem;opacity:.6">JPG &bull; PNG &bull; GIF &bull; WEBP &bull; Maks. 5MB</p>
                    </div>
                    <div class="prev-wrap" id="pw"><img id="pi" src="" alt="Preview"></div>
                    @error('photo')
                        <p class="ferr">{{ $message }}</p>
                    @enderror
                </div>

                <div class="fg">
                    <label for="title">Judul <span style="color:var(--c-red)">*</span></label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}"
                        placeholder="Beri judul yang menarik">
                    @error('title')
                        <p class="ferr">{{ $message }}</p>
                    @enderror
                </div>

                <div class="fg">
                    <label for="desc">Deskripsi</label>
                    <textarea id="desc" name="description" placeholder="Ceritakan tentang foto ini...">{{ old('description') }}</textarea>
                </div>

                @if ($albums->isNotEmpty())
                    <div class="fg">
                        <label for="alb">Album (opsional)</label>
                        <select id="alb" name="album_id">
                            <option value="">— Tanpa Album —</option>
                            @foreach ($albums as $a)
                                <option value="{{ $a->id }}"
                                    {{ old('album_id', $selectedAlbum) == $a->id ? 'selected' : '' }}>{{ $a->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="info-box">&#128161; Belum ada album. <a href="{{ route('albums.create') }}">Buat album
                            baru</a> untuk mengorganisir foto.</div>
                @endif

                <div class="divider"></div>

                <div class="fg">
                    <label>Visibilitas</label>
                    <div class="tog-row">
                        <label class="tog">
                            <input type="checkbox" name="is_public" value="1" id="vc"
                                {{ old('is_public') ? 'checked' : '' }}>
                            <span class="tog-t"></span>
                        </label>
                        <span class="tog-lbl" id="vt">
                            @if (old('is_public'))
                                <strong>&#127757; Publik</strong> — Tampil di Explore@else<strong>&#128274; Privat</strong>
                                — Hanya Anda yang bisa lihat
                            @endif
                        </span>
                    </div>
                </div>

                <div style="display:flex;gap:.75rem;margin-top:1.5rem">
                    <button type="submit" class="btn btn-pri" style="flex:1;justify-content:center">&#128640; Unggah
                        Sekarang</button>
                    <a href="{{ route('photos.index') }}" class="btn btn-sec">Batal</a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            (function() {
                var fi = document.getElementById('fi'),
                    uz = document.getElementById('uz'),
                    pw = document.getElementById('pw'),
                    pi = document.getElementById('pi'),
                    vc = document.getElementById('vc'),
                    vt = document.getElementById('vt');

                function preview(f) {
                    var r = new FileReader();
                    r.onload = function(e) {
                        pi.src = e.target.result;
                        pw.style.display = 'block'
                    };
                    r.readAsDataURL(f);
                }
                fi.addEventListener('change', function() {
                    if (this.files[0]) preview(this.files[0])
                });
                uz.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    uz.classList.add('drag')
                });
                uz.addEventListener('dragleave', function() {
                    uz.classList.remove('drag')
                });
                uz.addEventListener('drop', function(e) {
                    e.preventDefault();
                    uz.classList.remove('drag');
                    var f = e.dataTransfer.files[0];
                    if (f) {
                        var dt = new DataTransfer();
                        dt.items.add(f);
                        fi.files = dt.files;
                        preview(f)
                    }
                });
                vc.addEventListener('change', function() {
                    vt.innerHTML = this.checked ? '<strong>&#127757; Publik</strong> — Tampil di Explore' :
                        '<strong>&#128274; Privat</strong> — Hanya Anda yang bisa lihat';
                });
            })();
        </script>
    @endpush

