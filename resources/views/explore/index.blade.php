@extends('layouts.app')
@section('title','Explore')
@section('content')

<div class="hero">
  <h1>Jelajahi <span>Foto</span><br>dari Semua Orang</h1>
  <p>Foto yang dibagikan publik oleh pengguna Lensify — siapa pun bisa melihatnya</p>
</div>

<form method="GET" action="{{ route('explore.index') }}" class="srow">
  <div class="sbox">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari foto publik...">
  </div>
  <button type="submit" class="btn btn-sec">Cari</button>
  @if(request('q'))
    <a href="{{ route('explore.index') }}" class="btn btn-ghost">Reset</a>
  @endif
</form>

@if($photos->isEmpty())
  <div class="empty">
    <div class="empty-i">&#127774;</div>
    <h3>{{ request('q') ? 'Tidak ada hasil' : 'Belum ada foto publik' }}</h3>
    <p>{{ request('q') ? 'Coba kata kunci yang lain.' : 'Jadilah yang pertama berbagi foto!' }}</p>
    @auth
      <a href="{{ route('photos.create') }}" class="btn btn-pri">Unggah Foto</a>
    @else
      <a href="{{ route('register') }}" class="btn btn-pri">Daftar &amp; Berbagi</a>
    @endauth
  </div>
@else
  <div style="margin-bottom:1rem;font-size:.8rem;color:var(--c-txt3)">
    {{ $photos->total() }} foto
    @if(request('q'))<strong style="color:var(--c-txt)"> &bull; "{{ request('q') }}"</strong>@endif
  </div>

  <div class="grid">
  @foreach($photos as $photo)
    @php $liked = $photo->isLikedBy(Auth::user()) @endphp
    <div class="pcard">
      <div class="pthumb">
        <img src="{{ $photo->url }}" alt="{{ e($photo->title) }}" loading="lazy">
        <div class="pov">
          <a href="{{ route('photos.show', $photo) }}">Lihat</a>
        </div>
        @auth
          <button class="lpill {{ $liked ? 'liked' : '' }}" data-id="{{ $photo->id }}">
            <span class="h">{{ $liked ? '&#10084;' : '&#129293;' }}</span>
            <span class="n">{{ $photo->likes_count }}</span>
          </button>
        @else
          <a href="{{ route('login') }}" class="lpill">
            <span>&#129293;</span><span>{{ $photo->likes_count }}</span>
          </a>
        @endauth
      </div>
      <div class="pbody">
        <div class="ptitle">{{ $photo->title }}</div>
        <div class="pmeta">
          <span>{{ $photo->user->name }}</span>
          <span>&middot;</span>
          <span>{{ $photo->created_at->diffForHumans() }}</span>
        </div>
      </div>
    </div>
  @endforeach
  </div>

  @if($photos->hasPages())
  <div class="pager">
    @if($photos->onFirstPage())
      <span class="off">&lsaquo;</span>
    @else
      <a href="{{ $photos->previousPageUrl() }}">&lsaquo;</a>
    @endif

    @for($i = 1; $i <= $photos->lastPage(); $i++)
      @if($i === $photos->currentPage())
        <span class="cur">{{ $i }}</span>
      @else
        <a href="{{ $photos->url($i) }}">{{ $i }}</a>
      @endif
    @endfor

    @if($photos->hasMorePages())
      <a href="{{ $photos->nextPageUrl() }}">&rsaquo;</a>
    @else
      <span class="off">&rsaquo;</span>
    @endif
  </div>
  @endif
@endif

@push('scripts')
<script>
(function(){
  var C = document.querySelector('meta[name=csrf-token]').content;
  document.querySelectorAll('.lpill[data-id]').forEach(function(b){
    b.addEventListener('click', function(e){
      e.preventDefault(); e.stopPropagation();
      fetch('/photos/'+b.dataset.id+'/like',{method:'POST',headers:{'X-CSRF-TOKEN':C,'Accept':'application/json'}})
        .then(function(r){return r.json()})
        .then(function(d){
          b.querySelector('.h').innerHTML = d.liked ? '&#10084;' : '&#129293;';
          b.querySelector('.n').textContent = d.count;
          b.classList.toggle('liked', d.liked);
        }).catch(console.error);
    });
  });
})();
</script>
@endpush
@endsection
