@extends('layouts.app')
@section('title', 'Explore')
@section('content')

<div class="hero">
    <h1>Jelajahi <span>Foto</span><br>dari Semua Orang</h1>
    <p>Foto yang dibagikan publik oleh pengguna Lensify — siapa pun bisa melihatnya</p>
</div>

<form method="GET" action="{{ route('explore.index') }}" class="srow">
    <div class="sbox">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
        </svg>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari foto publik...">
    </div>
    <button type="submit" class="btn btn-sec">Cari</button>
    @if(request('q'))
        <a href="{{ route('explore.index') }}" class="btn btn-ghost">Reset</a>
    @endif
</form>

@if($photos->isEmpty())
    <div class="empty">
        <div class="empty-i">🌅</div>
        @if(request('q'))
            <h3>Tidak ada hasil</h3>
            <p>Coba kata kunci yang lain.</p>
        @else
            <h3>Belum ada foto publik</h3>
            <p>Jadilah yang pertama berbagi foto!</p>
        @endif
        @auth
            <a href="{{ route('photos.create') }}" class="btn btn-pri">Unggah Foto</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-pri">Daftar &amp; Berbagi</a>
        @endauth
    </div>
@else
    <div style="margin-bottom:1rem;font-size:.8rem;color:var(--txt3)">
        {{ $photos->total() }} foto
        @if(request('q'))
            · <strong style="color:var(--txt)">"{{ request('q') }}"</strong>
        @endif
    </div>

    <div class="grid">
        @foreach($photos as $photo)
            @php $liked = $photo->isLikedBy(Auth::user()); @endphp
            <div class="pcard">
                <div class="pthumb">
                    <img src="{{ $photo->url }}" alt="{{ e($photo->title) }}" loading="lazy">

                    <div class="pov">
                        <a href="{{ route('photos.show', $photo) }}">Lihat</a>
                    </div>

                    @auth
                        <button class="lpill {{ $liked ? 'liked' : '' }}" data-id="{{ $photo->id }}">
                            @if($liked)
                                <span class="h">❤️</span>
                            @else
                                <span class="h">🤍</span>
                            @endif
                            <span class="n">{{ $photo->likes_count }}</span>
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="lpill">
                            <span class="h">🤍</span>
                            <span>{{ $photo->likes_count }}</span>
                        </a>
                    @endauth
                </div>

                <div class="pbody">
                    <div class="ptitle">{{ $photo->title }}</div>
                    <div class="pmeta">
                        {{-- Nama uploader --}}
                        <span style="font-weight:600;color:var(--txt2)">{{ $photo->user->name }}</span>
                        <span>·</span>
                        <span>{{ $photo->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($photos->hasPages())
        <div class="pager">
            @if($photos->onFirstPage())
                <span class="off">‹</span>
            @else
                <a href="{{ $photos->previousPageUrl() }}">‹</a>
            @endif
            @for($i = 1; $i <= $photos->lastPage(); $i++)
                @if($i === $photos->currentPage())
                    <span class="cur">{{ $i }}</span>
                @else
                    <a href="{{ $photos->url($i) }}">{{ $i }}</a>
                @endif
            @endfor
            @if($photos->hasMorePages())
                <a href="{{ $photos->nextPageUrl() }}">›</a>
            @else
                <span class="off">›</span>
            @endif
        </div>
    @endif
@endif

@push('scripts')
<script>
(function () {
    var CSRF = document.querySelector('meta[name="csrf-token"]').content;
    document.querySelectorAll('.lpill[data-id]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            fetch('/photos/' + btn.dataset.id + '/like', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
            })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                btn.querySelector('.h').textContent = d.liked ? '❤️' : '🤍';
                btn.querySelector('.n').textContent = d.count;
                btn.classList.toggle('liked', d.liked);
            }).catch(console.error);
        });
    });
}());
</script>
@endpush

@endsection
