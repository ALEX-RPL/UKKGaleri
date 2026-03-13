@extends('layouts.app')
@section('title', 'Galeri Saya')
@section('content')

<div class="ph">
    <div class="ph-l">
        <h1>Galeri <span>Saya</span></h1>
        <p>{{ Auth::user()->photos()->count() }} foto tersimpan</p>
    </div>
    <a href="{{ route('photos.create') }}" class="btn btn-pri">+ Unggah Foto</a>
</div>

<form method="GET" action="{{ route('photos.index') }}" class="srow">
    <div class="sbox">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari foto Anda...">
        @if(request('album'))
            <input type="hidden" name="album" value="{{ request('album') }}">
        @endif
    </div>
    <button type="submit" class="btn btn-sec">Cari</button>
    @if(request('q') || request('album'))
        <a href="{{ route('photos.index') }}" class="btn btn-ghost">Reset</a>
    @endif
</form>

@if($albums->isNotEmpty())
    <div class="chips">
        <a href="{{ route('photos.index', request()->except('album','page')) }}"
           class="chip {{ !request('album') ? 'on' : '' }}">Semua</a>
        @foreach($albums as $alb)
            <a href="{{ route('photos.index', array_merge(request()->except('page'), ['album' => $alb->id])) }}"
               class="chip {{ request('album') == $alb->id ? 'on' : '' }}">
                {{ $alb->name }}
                <span style="opacity:.5">({{ $alb->photos_count }})</span>
            </a>
        @endforeach
    </div>
@endif

@if($photos->isEmpty())
    <div class="empty">
        <div class="empty-i">📷</div>
        @if(request('q') || request('album'))
            <h3>Tidak ada hasil</h3>
            <p>Ubah filter atau kata kunci pencarian.</p>
        @else
            <h3>Galeri kosong</h3>
            <p>Unggah foto pertama Anda sekarang!</p>
            <a href="{{ route('photos.create') }}" class="btn btn-pri">Unggah Foto Pertama</a>
        @endif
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
                        <form method="POST" action="{{ route('photos.destroy', $photo) }}"
                              onsubmit="return confirm('Hapus foto ini?')"
                              style="flex:1;display:flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="del" style="width:100%">Hapus</button>
                        </form>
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
                        @if($photo->album)
                            <span>·</span>
                            <span class="tag tag-alb" style="font-size:.63rem;padding:.12rem .42rem">{{ $photo->album->name }}</span>
                        @endif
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
