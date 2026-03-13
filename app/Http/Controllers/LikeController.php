<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Photo $photo): JsonResponse
    {
        $user = Auth::user();

        abort_unless(
            $photo->is_public || $photo->user_id === $user->id,
            403
        );

        $like = $photo->likes()->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $photo->likes()->create(['user_id' => $user->id]);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'count' => $photo->likes()->count(),
        ]);
    }
}
