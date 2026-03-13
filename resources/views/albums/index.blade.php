@extends('layouts.app')
@section('title', 'Album Saya')
@section('content')

<div class="ph">
    <div class="ph-l">
        <h1>Album <span>Saya</span></h1>
        <p>{{ $albums->count() }} album dibuat</p>
    </div>
    <a href="{{ route('albums.create') }}" class="btn btn-pri">+ Buat Album</a>
</div>

@if($albums->isEmpty())
    <div class="empty">
        <div class="empty-i">📂</div>
        <h3>Belum ada album</h3>
        <p>Buat album untuk mengorganisir foto berdasarkan tema atau acara.</p>
        <a href="{{ route('albums.create') }}" class="btn btn-pri">Buat Album Pertama</a>
    </div>
@else
    <div class="agrid">
        @foreach($albums as $alb)
            @php $cover = $alb->photos->first(); @endphp
            <a href="{{ route('albums.show', $alb) }}" class="acard">
                <div class="acov">
                    @if($cover)
                        <img src="{{ $cover->url }}" alt="{{ e($alb->name) }}" loading="lazy">
                    @else
                        <div class="aempty">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="m21 15-5-5L5 21"/>
                            </svg>
                        </div>
                    @endif
                    <span class="acnt">{{ $alb->photos_count }} foto</span>
                </div>
                <div class="abody">
                    <div class="aname">{{ $alb->name }}</div>
                    @if($alb->description)
                        <div class="adesc">{{ $alb->description }}</div>
                    @endif
                    <div class="adesc" style="margin-top:.2rem">{{ $alb->created_at->diffForHumans() }}</div>
                </div>
            </a>
        @endforeach
    </div>
@endif

@endsection
