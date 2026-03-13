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
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.35-4.35" />
            </svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari foto Anda...">
            @if (request('album'))
                <input type="hidden" name="album" value="{{ request('album') }}">
            @endif
        </div>
        <button type="submit" class="btn btn-sec">Cari</button>
        @if (request('q') || request('album'))
            <a href="{{ route('photos.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    @if ($albums->isNotEmpty())
        <div class="chips">
            <a href="{{ route('photos.index', request()->except('album', 'page')) }}"
                class="chip {{ !request('album') ? 'on' : '' }}">Semua</a>
            @foreach ($albums as $alb)
                <a href="{{ route('photos.index', array_merge(request()->except('page'), ['album' => $alb->id])) }}"
                    class="chip {{ request('album') == $alb->id ? 'on' : '' }}">
                    {{ $alb->name }} <span style="opacity:.5">({{ $alb->photos_count }})</span>
                </a>
            @endforeach
        </div>
    @endif

    @if ($photos->isEmpty())
        <div class="empty">
            <div class="empty-i">&#128247;</div>
            <h3>{{ request('q') || request('album') ? 'Tidak ada hasil' : 'Galeri kosong' }}</h3>
            <p>{{ request('q') || request('album') ? 'Ubah filter atau kata kunci pencarian.' : 'Unggah foto pertama Anda sekarang!' }}
            </p>
            @if (!request('q') && !request('album'))
                <a href="{{ route('photos.create') }}" class="btn btn-pri">Unggah Foto Pertama</a>
            @endif
        </div>
    @else
        <div class="grid">
            @foreach ($photos as $photo)
                @php $liked = $photo->isLikedBy(Auth::user()) @endphp
                <div class="pcard">
                    <div class="pthumb">
                        <img src="{{ $photo->url }}" alt="{{ e($photo->title) }}" loading="lazy">
                        <div class="pov">
                            <a href="{{ route('photos.show', $photo) }}">Lihat</a>
                            <a href="{{ route('photos.edit', $photo) }}">Edit</a>
                            <form method="POST" action="{{ route('photos.destroy', $photo) }}"
                                onsubmit="return confirm('Hapus foto ini?')" style="flex:1;display:flex">
                                @csrf @method('DELETE')
                                <button type="submit" class="del" style="width:100%">Hapus</button>
                            </form>
                        </div>
                        <div class="pvis">
                            @if ($photo->is_public)
                                <span class="tag tag-pub">&#127757; Publik</span>
                            @else
                                <span class="tag tag-prv">&#128274; Privat</span>
                            @endif
                        </div>
                        <div class="lpill {{ $liked ? 'liked' : '' }}" style="pointer-events:none">
                            <span class="h">{{ $liked ? '&#10084;' : '&#129293;' }}</span>
                            <span>{{ $photo->likes_count }}</span>
                        </div>
                    </div>
                    <div class="pbody">
                        <div class="ptitle">{{ $photo->title }}</div>
                        <div class="pmeta">
                            @if ($photo->album)
                                <span class="tag tag-alb" style="font-size:.65rem">{{ $photo->album->name }}</span>
                            @endif
                            <span>{{ $photo->created_at->diffForHumans() }}</span>
                            <span>&middot;</span>
                            <span>{{ $photo->file_size_formatted }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($photos->hasPages())
            <div class="pager">
                @if ($photos->onFirstPage())
                <span class="off">&lsaquo;</span>@else<a href="{{ $photos->previousPageUrl() }}">&lsaquo;</a>
                @endif
                @for ($i = 1; $i <= $photos->lastPage(); $i++)
                    @if ($i === $photos->currentPage())
                    <span class="cur">{{ $i }}</span>@else<a
                            href="{{ $photos->url($i) }}">{{ $i }}</a>
                    @endif
                @endfor
                @if ($photos->hasMorePages())
                <a href="{{ $photos->nextPageUrl() }}">&rsaquo;</a>@else<span class="off">&rsaquo;</span>
                @endif
            </div>
        @endif
    @endif
@endsection
