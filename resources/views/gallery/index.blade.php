@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-semibold">Galeri Foto Saya</h1>
            <p class="text-xs text-gray-500">
                Kelola foto pribadi Anda, atur album, dan tentukan apakah foto publik atau privat.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('albums.index') }}"
                class="px-3 py-2 rounded border border-gray-300 text-xs hover:bg-gray-50"
            >
                Kelola Album
            </a>
            <a
                href="{{ route('gallery.create') }}"
                class="px-4 py-2 rounded bg-blue-600 text-white text-sm hover:bg-blue-700"
            >
                + Tambah Foto
            </a>
        </div>
    </div>

    @if ($photos->isEmpty())
        <div class="bg-white rounded shadow px-4 py-8 text-center text-gray-500">
            Belum ada foto. Klik tombol <strong>Tambah Foto</strong> untuk mulai mengisi galeri.
        </div>
    @else
        <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 md:grid-cols-3">
            @foreach ($photos as $photo)
                <div class="bg-white rounded-xl shadow overflow-hidden flex flex-col border border-gray-100">
                    <img
                        src="{{ asset('storage/' . $photo->image_path) }}"
                        alt="{{ $photo->title }}"
                        class="h-40 w-full object-cover transition-transform duration-200 hover:scale-105"
                    >
                    <div class="p-3 flex-1 flex flex-col">
                        <div class="flex items-start justify-between gap-2 mb-1">
                            <h2 class="font-semibold text-sm line-clamp-1">{{ $photo->title }}</h2>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px]
                                {{ $photo->is_public ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $photo->is_public ? 'Publik' : 'Privat' }}
                            </span>
                        </div>
                        @if ($photo->album)
                            <p class="text-[11px] text-blue-600 mb-1">
                                Album: <span class="font-medium">{{ $photo->album->name }}</span>
                            </p>
                        @endif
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
                        <div class="mt-3 flex gap-2">
                            <form
                                action="{{ route('photos.like', $photo) }}"
                                method="POST"
                                class="flex-1"
                            >
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full text-center text-xs px-2 py-1 rounded-full border border-pink-500 text-pink-600 hover:bg-pink-50"
                                >
                                    Like / Batal Like
                                </button>
                            </form>
                            <a
                                href="{{ route('gallery.edit', $photo) }}"
                                class="flex-1 text-center text-xs px-2 py-1 rounded border border-blue-500 text-blue-600 hover:bg-blue-50"
                            >
                                Edit
                            </a>
                            <form
                                action="{{ route('gallery.destroy', $photo) }}"
                                method="POST"
                                class="flex-1"
                                onsubmit="return confirm('Yakin ingin menghapus foto ini?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="w-full text-center text-xs px-2 py-1 rounded border border-red-500 text-red-600 hover:bg-red-50"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $photos->links() }}
        </div>
    @endif
@endsection

