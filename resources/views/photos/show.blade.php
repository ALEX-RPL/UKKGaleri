@extends('layouts.app')
@section('title',$photo->title)
@section('content')

<div class="bc">
  @auth<a href="{{ route('photos.index') }}">Galeri Saya</a>@else<a href="{{ route('explore.index') }}">Explore</a>@endauth
  <span>&rsaquo;</span><span>{{ $photo->title }}</span>
</div>

<div class="show-wrap">
  <div>
    <img src="{{ $photo->url }}" alt="{{ e($photo->title) }}" class="show-img">
  </div>

  <div class="sb">
    <div class="sb-top">
      <h2>{{ $photo->title }}</h2>
      <div style="display:flex;gap:.35rem;flex-wrap:wrap;margin-top:.4rem">
        @if($photo->is_public)<span class="tag tag-pub">&#127757; Publik</span>@else<span class="tag tag-prv">&#128274; Privat</span>@endif
        @if($photo->album)<span class="tag tag-alb">{{ $photo->album->name }}</span>@endif
      </div>
    </div>

    <div class="sb-body">
      @if($photo->description)
        <p style="font-size:.83rem;color:var(--c-txt2);line-height:1.7;margin-bottom:1rem">{{ $photo->description }}</p>
      @endif
      <div class="mrow"><span class="mk">Fotografer</span><span class="mv">{{ $photo->user->name }}</span></div>
      <div class="mrow"><span class="mk">Diunggah</span><span class="mv">{{ $photo->created_at->format('d M Y') }}</span></div>
      <div class="mrow"><span class="mk">Ukuran</span><span class="mv">{{ $photo->file_size_formatted }}</span></div>
      <div class="mrow"><span class="mk">Like</span><span class="mv" id="meta-lc">&#10084; {{ $likesCount }}</span></div>
    </div>

    {{-- Like button --}}
    <div style="padding:.9rem 1.3rem;border-top:1px solid var(--c-bdr)">
      @auth
        <button id="lbtn" class="lbig {{ $isLiked ? 'liked' : '' }}" data-id="{{ $photo->id }}">
          <span class="h">{{ $isLiked ? '&#10084;' : '&#129293;' }}</span>
          <span id="llbl">{{ $isLiked ? 'Sudah Dilike' : 'Like Foto Ini' }}</span>
          <span id="lcnt" style="margin-left:auto;background:var(--c-s2);border-radius:99px;padding:.1rem .55rem;font-size:.76rem">{{ $likesCount }}</span>
        </button>
      @else
        <a href="{{ route('login') }}" class="lbig">
          <span>&#129293;</span><span>Login untuk like</span>
          <span style="margin-left:auto;background:var(--c-s2);border-radius:99px;padding:.1rem .55rem;font-size:.76rem">{{ $likesCount }}</span>
        </a>
      @endauth
    </div>

    @auth
      @if(Auth::id()===$photo->user_id || Auth::user()->isAdmin())
      <div class="sb-acts">
        <div class="vc {{ $photo->is_public ? 'pub' : '' }}">
          <div class="vc-hd"><span>{{ $photo->is_public ? '&#127757;' : '&#128274;' }}</span><span>{{ $photo->is_public ? 'Foto Publik' : 'Foto Privat' }}</span></div>
          <p>{{ $photo->is_public ? 'Semua orang bisa melihat di halaman Explore.' : 'Hanya Anda yang bisa melihat.' }}</p>
          <form method="POST" action="{{ route('photos.visibility', $photo) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-sec btn-sm btn-full" style="justify-content:center">
              {{ $photo->is_public ? '&#128274; Jadikan Privat' : '&#127757; Jadikan Publik' }}
            </button>
          </form>
        </div>
        <a href="{{ route('photos.edit', $photo) }}" class="btn btn-sec btn-full" style="justify-content:center">&#9998; Edit Foto</a>
        <form method="POST" action="{{ route('photos.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini? Tidak bisa dibatalkan.')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-full">&#128465; Hapus Foto</button>
        </form>
      </div>
      @endif
    @endauth
  </div>
</div>

@push('scripts')
<script>
(function(){
  var btn=document.getElementById('lbtn');
  if(!btn)return;
  var C=document.querySelector('meta[name=csrf-token]').content;
  btn.addEventListener('click',function(){
    fetch('/photos/'+btn.dataset.id+'/like',{method:'POST',headers:{'X-CSRF-TOKEN':C,'Accept':'application/json'}})
      .then(function(r){return r.json()})
      .then(function(d){
        btn.querySelector('.h').innerHTML=d.liked?'&#10084;':'&#129293;';
        document.getElementById('llbl').textContent=d.liked?'Sudah Dilike':'Like Foto Ini';
        document.getElementById('lcnt').textContent=d.count;
        document.getElementById('meta-lc').textContent='❤ '+d.count;
        btn.classList.toggle('liked',d.liked);
      }).catch(console.error);
  });
})();
</script>
@endpush
@endsection
