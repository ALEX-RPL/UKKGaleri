@extends('layouts.app')
@section('title', $photo->title)
@section('content')

<div class="bc">
    @auth
        <a href="{{ route('photos.index') }}">Galeri Saya</a>
    @else
        <a href="{{ route('explore.index') }}">Explore</a>
    @endauth
    <span>›</span>
    <span>{{ $photo->title }}</span>
</div>

<div class="show-wrap">
    {{-- Foto --}}
    <div>
        <img src="{{ $photo->url }}" alt="{{ e($photo->title) }}" class="show-img">
    </div>

    {{-- Sidebar --}}
    <div class="sb">
        <div class="sb-top">
            <h2>{{ $photo->title }}</h2>
            <div style="display:flex;gap:.35rem;flex-wrap:wrap;margin-top:.4rem">
                @if($photo->is_public)
                    <span class="tag tag-pub">🌍 Publik</span>
                @else
                    <span class="tag tag-prv">🔒 Privat</span>
                @endif
                @if($photo->album)
                    <span class="tag tag-alb">{{ $photo->album->name }}</span>
                @endif
            </div>
        </div>

        <div class="sb-body">
            @if($photo->description)
                <p style="font-size:.83rem;color:var(--txt2);line-height:1.7;margin-bottom:1rem">
                    {{ $photo->description }}
                </p>
            @endif
            <div class="mrow">
                <span class="mk">Fotografer</span>
                <span class="mv">{{ $photo->user->name }}</span>
            </div>
            <div class="mrow">
                <span class="mk">Diunggah</span>
                <span class="mv">{{ $photo->created_at->format('d M Y') }}</span>
            </div>
            <div class="mrow">
                <span class="mk">Ukuran</span>
                <span class="mv">{{ $photo->file_size_formatted }}</span>
            </div>
            <div class="mrow">
                <span class="mk">Like</span>
                <span class="mv" id="meta-lc">❤ {{ $likesCount }}</span>
            </div>
        </div>

        {{-- Like button --}}
        <div style="padding:.9rem 1.2rem;border-top:1px solid var(--bdr)">
            @auth
                <button id="lbtn" class="lbig {{ $isLiked ? 'liked' : '' }}" data-id="{{ $photo->id }}">
                    @if($isLiked)
                        <span class="h">❤️</span>
                    @else
                        <span class="h">🤍</span>
                    @endif
                    <span id="llbl">{{ $isLiked ? 'Sudah Dilike' : 'Like Foto Ini' }}</span>
                    <span id="lcnt" style="margin-left:auto;background:var(--s2);border-radius:99px;padding:.1rem .55rem;font-size:.76rem">
                        {{ $likesCount }}
                    </span>
                </button>
            @else
                <a href="{{ route('login') }}" class="lbig">
                    <span>🤍</span>
                    <span>Login untuk like</span>
                    <span style="margin-left:auto;background:var(--s2);border-radius:99px;padding:.1rem .55rem;font-size:.76rem">
                        {{ $likesCount }}
                    </span>
                </a>
            @endauth
        </div>

        {{-- Aksi pemilik / admin ONLY — bukan orang lain --}}
        @auth
            @if(Auth::id() === $photo->user_id || Auth::user()->isAdmin())
                <div class="sb-acts">
                    {{-- Visibility card --}}
                    <div class="vc {{ $photo->is_public ? 'pub' : '' }}">
                        <div class="vc-hd">
                            @if($photo->is_public)
                                <span>🌍</span><span>Foto Publik</span>
                            @else
                                <span>🔒</span><span>Foto Privat</span>
                            @endif
                        </div>
                        <p>
                            @if($photo->is_public)
                                Semua orang bisa melihat di halaman Explore.
                            @else
                                Hanya Anda yang bisa melihat.
                            @endif
                        </p>
                        <form method="POST" action="{{ route('photos.visibility', $photo) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sec btn-sm btn-full" style="justify-content:center">
                                @if($photo->is_public)
                                    🔒 Jadikan Privat
                                @else
                                    🌍 Jadikan Publik
                                @endif
                            </button>
                        </form>
                    </div>

                    <a href="{{ route('photos.edit', $photo) }}" class="btn btn-sec btn-full" style="justify-content:center">
                        ✏️ Edit Foto
                    </a>

                    <form method="POST" action="{{ route('photos.destroy', $photo) }}"
                          onsubmit="return confirm('Hapus foto ini? Tidak bisa dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-full">🗑️ Hapus Foto</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</div>

@push('scripts')
<script>
(function () {
    var btn = document.getElementById('lbtn');
    if (!btn) return;
    var CSRF = document.querySelector('meta[name="csrf-token"]').content;
    btn.addEventListener('click', function () {
        fetch('/photos/' + btn.dataset.id + '/like', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            btn.querySelector('.h').textContent = d.liked ? '❤️' : '🤍';
            document.getElementById('llbl').textContent = d.liked ? 'Sudah Dilike' : 'Like Foto Ini';
            document.getElementById('lcnt').textContent = d.count;
            document.getElementById('meta-lc').textContent = '❤ ' + d.count;
            btn.classList.toggle('liked', d.liked);
        }).catch(console.error);
    });
}());
</script>
@endpush

@endsection
