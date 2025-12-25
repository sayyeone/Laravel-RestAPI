<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MovieCategory;

class Movie extends Model
{
    use HasFactory;

    protected $table = 'movies';

    protected $fillable = [
        'title',
        'description',
        'rating',
        'release_year',
        'category_id',
        'thumbnail'
    ];

    public function category()
    {
        return $this->belongsTo(MovieCategory::class, 'category_id');
    }
}
