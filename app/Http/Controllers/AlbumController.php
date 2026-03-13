<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Auth::user()->albums()
            ->withCount('photos')
            ->with(['photos' => fn($q) => $q->latest()->limit(1)])
            ->latest()->get();
        return view('albums.index', compact('albums'));
    }

    public function create() { return view('albums.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        Auth::user()->albums()->create($request->only('name', 'description'));
        return redirect()->route('albums.index')
            ->with('success', 'Album "' . $request->name . '" berhasil dibuat!');
    }

    public function show(Album $album)
    {
        abort_unless($album->user_id === Auth::id(), 403);
        $photos = $album->photos()->with('user')->withCount('likes')->latest()->paginate(12);
        return view('albums.show', compact('album', 'photos'));
    }

    public function edit(Album $album)
    {
        abort_unless($album->user_id === Auth::id(), 403);
        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        abort_unless($album->user_id === Auth::id(), 403);
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        $album->update($request->only('name', 'description'));
        return redirect()->route('albums.show', $album)
            ->with('success', 'Album berhasil diperbarui!');
    }

    public function destroy(Album $album)
    {
        abort_unless($album->user_id === Auth::id(), 403);
        $album->delete();
        return redirect()->route('albums.index')
            ->with('success', 'Album dihapus. Foto tetap ada di galeri Anda.');
    }
}
