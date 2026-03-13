<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'album_id', 'title', 'description',
        'filename', 'original_name', 'mime_type', 'file_size', 'is_public',
    ];

    protected $casts = ['is_public' => 'boolean'];

    public function user()  { return $this->belongsTo(User::class); }
    public function album() { return $this->belongsTo(Album::class); }
    public function likes() { return $this->hasMany(Like::class); }

    public function getUrlAttribute(): string
    {
        return asset('storage/photos/' . $this->filename);
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $b = $this->file_size;
        if ($b >= 1048576) return round($b / 1048576, 2) . ' MB';
        if ($b >= 1024)    return round($b / 1024, 2)    . ' KB';
        return $b . ' B';
    }

    /** Cek apakah user ini sudah like — gunakan loaded relation bila tersedia */
    public function isLikedBy(?User $user): bool
    {
        if (!$user) return false;
        if ($this->relationLoaded('likes')) {
            return $this->likes->contains('user_id', $user->id);
        }
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}
