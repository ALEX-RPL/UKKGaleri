@extends('layouts.app')
@section('title', $album->name)
@section('content')

<div class="bc">
    <a href="{{ route('albums.index') }}">Album</a>
    <span>›</span>
    <span>{{ $album->name }}</span>
</div>

<div class="ph">
    <div class="ph-l">
        <h1>{{ $album->name }}</h1>
        @if($album->description)
            <p>{{ $album->description }}</p>
        @endif
    </div>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap">
        <a href="{{ route('albums.edit', $album) }}" class="btn btn-sec btn-sm">✏️ Edit</a>
        <form method="POST" action="{{ route('albums.destroy', $album) }}"
              onsubmit="return confirm('Hapus album? Foto tidak ikut terhapus.')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">🗑️ Hapus</button>
        </form>
    </div>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;flex-wrap:wrap;gap:.5rem">
    <span style="font-size:.8rem;color:var(--txt3)">{{ $photos->total() }} foto</span>
    <a href="{{ route('photos.create', ['album' => $album->id]) }}" class="btn btn-sec btn-sm">+ Tambah Foto</a>
</div>

@if($photos->isEmpty())
    <div class="empty">
        <div class="empty-i">🖼️</div>
        <h3>Album masih kosong</h3>
        <p>Unggah foto dan pilih album ini saat mengunggah.</p>
        <a href="{{ route('photos.create', ['album' => $album->id]) }}" class="btn btn-pri">Unggah Foto</a>
    </div>
@else
    <div class="grid">
        @foreach($photos as $photo)
            @php $liked = $photo->isLikedBy(Auth::user()); @endphp
            <div class="pcard">
                <div class="pthumb">
                    <img src="{{ $photo->url }}" alt="{{ e($photo->title) }}" loading="lazy">

                    <div class="pov">
                        <a href="{{ route('photos.show', $photo) }}">Lihat</a>
                        <a href="{{ route('photos.edit', $photo) }}">Edit</a>
                    </div>

                    <div class="pvis">
                        @if($photo->is_public)
                            <span class="tag tag-pub">🌍</span>
                        @else
                            <span class="tag tag-prv">🔒</span>
                        @endif
                    </div>

                    <div class="lpill {{ $liked ? 'liked' : '' }}" style="pointer-events:none">
                        @if($liked)
                            <span class="h">❤️</span>
                        @else
                            <span class="h">🤍</span>
                        @endif
                        <span>{{ $photo->likes_count }}</span>
                    </div>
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

@endsection
