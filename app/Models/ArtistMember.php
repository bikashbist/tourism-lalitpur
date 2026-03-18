<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArtistMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'designation',
        'short_description',
        'image',
        'display_order',
        'status',
        'blog_id'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}