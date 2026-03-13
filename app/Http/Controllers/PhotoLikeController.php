<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\PhotoLike;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class PhotoLikeController extends Controller
{
    public function toggle(Photo $photo): RedirectResponse
    {
        $user = Auth::user();

        // Hanya boleh like foto publik atau foto milik sendiri
        if (! $photo->is_public && $photo->user_id !== $user->id) {
            abort(403);
        }

        $existing = PhotoLike::where('user_id', $user->id)
            ->where('photo_id', $photo->id)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            PhotoLike::create([
                'user_id' => $user->id,
                'photo_id' => $photo->id,
            ]);
        }

        return back();
    }
}

