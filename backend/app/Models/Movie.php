<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Movie extends Model
{
    use HasFactory;

    protected $appends = ['poster_url', 'banner_url'];

    // Mass assignable attributes
    protected $fillable = [
        'title',
        'director',
        'cast',
        'description',
        'duration',
        'genre',
        'language',
        'subtitles',
        'poster',
        'banner',
    ];

    // Cast the subtitles JSON column to array automatically
    protected $casts = [
        'cast' => 'array',
        'subtitles' => 'array',
    ];

    /**
     * A movie has many showtimes
     */
    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }

    public function getPosterUrlAttribute()
    {
        return $this->poster 
            ? asset('storage/' . $this->poster)
            : null;
    }

    public function getBannerUrlAttribute()
    {
        return $this->banner 
            ? asset('storage/' . $this->banner)
            : null;
    }

}
