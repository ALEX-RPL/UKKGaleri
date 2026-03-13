@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto bg-white rounded shadow px-6 py-6">
        <h1 class="text-xl font-semibold mb-1">Tambah Foto</h1>
        <p class="text-xs text-gray-500 mb-4">Lengkapi informasi foto, pilih album, dan atur status publik/privat.</p>

        <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    class="w-full border rounded px-3 py-2 text-sm @error('title') border-red-500 @enderror"
                >
                @error('title')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (opsional)</label>
                <textarea
                    name="description"
                    rows="3"
                    class="w-full border rounded px-3 py-2 text-sm @error('description') border-red-500 @enderror"
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Album (opsional)</label>
                <select
                    name="album_id"
                    class="w-full border rounded px-3 py-2 text-sm @error('album_id') border-red-500 @enderror"
                >
                    <option value="">Tanpa album</option>
                    @foreach ($albums as $album)
                        <option value="{{ $album->id }}" @selected(old('album_id') == $album->id)>
                            {{ $album->name }}
                        </option>
                    @endforeach
                </select>
                @error('album_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <span class="block text-sm font-medium text-gray-700">Privasi Foto</span>
                <div class="flex gap-4 text-sm">
                    <label class="inline-flex items-center gap-2">
                        <input
                            type="radio"
                            name="is_public"
                            value="1"
                            class="rounded border-gray-300"
                            {{ old('is_public', '1') === '1' ? 'checked' : '' }}
                        >
                        <span>Publik (bisa dilihat semua orang)</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input
                            type="radio"
                            name="is_public"
                            value="0"
                            class="rounded border-gray-300"
                            {{ old('is_public') === '0' ? 'checked' : '' }}
                        >
                        <span>Privat (hanya Anda)</span>
                    </label>
                </div>
                @error('is_public')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">File Foto</label>
            <input
                type="file"
                name="photo"
                accept="image/*"
                required
                class="w-full text-sm @error('photo') border-red-500 @enderror"
            >
                @error('photo')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a
                    href="{{ route('photos.index') }}"
                    class="px-4 py-2 rounded border border-gray-300 text-sm hover:bg-gray-50"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-4 py-2 rounded bg-blue-600 text-white text-sm hover:bg-blue-700"
                >
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection

