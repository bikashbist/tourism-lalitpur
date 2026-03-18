<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photos extends Model
{
    use HasFactory;
    
    //fillable fields
    protected $fillable = ['album_id', 'image', 'youtube_url', 'type'];
}