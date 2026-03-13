@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-semibold">Galeri Publik</h1>
            <p class="text-xs text-gray-500">
                Jelajahi foto-foto yang dibagikan secara publik oleh para pengguna.
            </p>
        </div>

        @auth
            <a
                href="{{ route('gallery.index') }}"
                class="px-3 py-2 rounded border border-gray-300 text-xs hover:bg-gray-50"
            >
                Galeri Saya
            </a>
        @endauth
    </div>

    @if ($photos->isEmpty())
        <div class="bg-white rounded shadow px-4 py-8 text-center text-gray-500">
            Belum ada foto publik.
        </div>
    @else
        <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 md:grid-cols-3">
            @foreach ($photos as $photo)
                <div class="bg-white rounded-xl shadow overflow-hidden flex flex-col border border-gray-100">
                    <img
                        src="{{ asset('storage/' . $photo->image_path) }}"
                        alt="{{ $photo->title }}"
                        class="h-44 w-full object-cover transition-transform duration-200 hover:scale-105"
                    >
                    <div class="p-3 flex-1 flex flex-col">
                        <div class="flex items-start justify-between gap-2 mb-1">
                            <h2 class="font-semibold text-sm line-clamp-1">{{ $photo->title }}</h2>
                            @if ($photo->album)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] bg-blue-50 text-blue-700">
                                    {{ $photo->album->name }}
                                </span>
                            @endif
                        </div>

                        <p class="text-[11px] text-gray-500 mb-1">
                            oleh <span class="font-medium">{{ $photo->user->name }}</span>
                        </p>

                        @if ($photo->description)
                            <p class="text-xs text-gray-600 mb-2 line-clamp-3">
                                {{ $photo->description }}
                            </p>
                        @endif

                        <p class="text-[11px] text-gray-400 mt-auto flex items-center justify-between">
                            <span>{{ $photo->created_at->format('d M Y H:i') }}</span>

                            <span class="inline-flex items-center gap-1 text-[11px] text-pink-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3 h-3">
                                    <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" />
                                </svg>
                                {{ $photo->likes->count() }}
                            </span>
                        </p>

                        @auth
                            <form
                                action="{{ route('photos.like', $photo) }}"
                                method="POST"
                                class="mt-3"
                            >
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-full
                                        text-xs border border-pink-500 text-pink-600 hover:bg-pink-50"
                                >
                                    Suka / Batal Suka
                                </button>
                            </form>
                        @else
                            <p class="mt-3 text-[11px] text-gray-500">
                                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
                                untuk memberikan like.
                            </p>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $photos->links() }}
        </div>
    @endif
@endsection

