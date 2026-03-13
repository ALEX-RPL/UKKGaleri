<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExploreController extends Controller
{
    public function index(Request $request)
    {
        $query = Photo::where('is_public', true)
            ->with(['user', 'likes'])
            ->withCount('likes')
            ->latest();

        if ($s = $request->get('q')) {
            $query->where(fn($q) =>
                $q->where('title', 'like', "%$s%")
                  ->orWhere('description', 'like', "%$s%")
            );
        }

        $photos = $query->paginate(16)->withQueryString();
        return view('explore.index', compact('photos'));
    }
}
