<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    /** GET /photos — galeri milik user login */
    public function index(Request $request)
    {
        $query = Auth::user()->photos()
            ->with(['album', 'user'])
            ->withCount('likes')
            ->latest();

        if ($s = $request->get('q')) {
            $query->where(fn($q) =>
                $q->where('title', 'like', "%$s%")
                  ->orWhere('description', 'like', "%$s%")
            );
        }

        if ($aid = $request->get('album')) {
            $query->where('album_id', $aid);
        }

        $photos = $query->paginate(12)->withQueryString();
        $albums = Auth::user()->albums()->withCount('photos')->orderBy('name')->get();

        return view('photos.index', compact('photos', 'albums'));
    }

    /** GET /photos/create */
    public function create(Request $request)
    {
        $albums        = Auth::user()->albums()->orderBy('name')->get();
        $selectedAlbum = $request->integer('album', 0) ?: null;
        return view('photos.create', compact('albums', 'selectedAlbum'));
    }

    /** POST /photos */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'album_id'    => ['nullable', 'integer', 'exists:albums,id'],
            'photo'       => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
        ]);

        if ($request->filled('album_id')) {
            abort_unless(
                Auth::user()->albums()->where('id', $request->album_id)->exists(),
                403
            );
        }

        $file     = $request->file('photo');
        $filename = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());

        // Simpan ke storage/app/public/photos/
        $file->storeAs('photos', $filename, 'public');

        Auth::user()->photos()->create([
            'title'         => $request->title,
            'description'   => $request->description,
            'album_id'      => $request->album_id ?: null,
            'is_public'     => $request->boolean('is_public'),
            'filename'      => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type'     => $file->getMimeType(),
            'file_size'     => $file->getSize(),
        ]);

        return redirect()->route('photos.index')
            ->with('success', 'Foto berhasil diunggah!');
    }

    /**
     * GET /photos/{photo}
     * Publik: semua orang bisa lihat foto publik (dari Explore).
     * Privat: hanya pemilik & admin.
     */
    public function show(Photo $photo)
    {
        $user = Auth::user();

        if (!$photo->is_public) {
            abort_unless(
                $user && ($user->id === $photo->user_id || $user->isAdmin()),
                403,
                'Foto ini bersifat privat.'
            );
        }

        $photo->load(['user', 'album', 'likes']);
        $likesCount = $photo->likes->count();
        $isLiked    = $photo->isLikedBy($user);

        return view('photos.show', compact('photo', 'likesCount', 'isLiked'));
    }

    /** GET /photos/{photo}/edit */
    public function edit(Photo $photo)
    {
        $this->gate($photo);
        $albums = Auth::user()->albums()->orderBy('name')->get();
        return view('photos.edit', compact('photo', 'albums'));
    }

    /** PUT /photos/{photo} */
    public function update(Request $request, Photo $photo)
    {
        $this->gate($photo);

        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'album_id'    => ['nullable', 'integer', 'exists:albums,id'],
            'photo'       => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
        ]);

        if ($request->filled('album_id')) {
            abort_unless(
                Auth::user()->albums()->where('id', $request->album_id)->exists(),
                403
            );
        }

        $data = [
            'title'       => $request->title,
            'description' => $request->description,
            'album_id'    => $request->album_id ?: null,
            'is_public'   => $request->boolean('is_public'),
        ];

        if ($request->hasFile('photo')) {
            Storage::disk('public')->delete('photos/' . $photo->filename);
            $file     = $request->file('photo');
            $filename = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
            $file->storeAs('photos', $filename, 'public');
            $data['filename']      = $filename;
            $data['original_name'] = $file->getClientOriginalName();
            $data['mime_type']     = $file->getMimeType();
            $data['file_size']     = $file->getSize();
        }

        $photo->update($data);

        return redirect()->route('photos.show', $photo)
            ->with('success', 'Foto berhasil diperbarui!');
    }

    /** DELETE /photos/{photo} */
    public function destroy(Photo $photo)
    {
        $this->gate($photo);
        Storage::disk('public')->delete('photos/' . $photo->filename);
        $photo->delete();
        return redirect()->route('photos.index')
            ->with('success', 'Foto berhasil dihapus.');
    }

    /** PATCH /photos/{photo}/visibility */
    public function toggleVisibility(Photo $photo)
    {
        $this->gate($photo);
        $photo->update(['is_public' => !$photo->is_public]);
        return back()->with('success', $photo->is_public
            ? 'Foto sekarang PUBLIK — bisa dilihat semua orang.'
            : 'Foto sekarang PRIVAT — hanya Anda yang bisa melihat.');
    }

    private function gate(Photo $photo): void
    {
        abort_unless(
            Auth::user()->id === $photo->user_id || Auth::user()->isAdmin(),
            403
        );
    }
}
