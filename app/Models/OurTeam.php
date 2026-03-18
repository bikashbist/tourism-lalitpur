<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OurTeam extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'short_description',
        'image',
        'designation',
        'display_order',
        'status'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
        'display_order' => 'integer',
        'title' => 'array', // Multilingual support
        'short_description' => 'array', // Multilingual support
        'designation' => 'array' // Multilingual support
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    /**
     * Accessor for image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset($this->image);
        }
        return asset('images/default-profile.jpg');
    }

    /**
     * Accessor to get current language title
     */
    public function getCurrentTitleAttribute()
    {
        return $this->getTranslatedAttribute('title');
    }

    /**
     * Accessor to get current language designation
     */
    public function getCurrentDesignationAttribute()
    {
        return $this->getTranslatedAttribute('designation');
    }

    /**
     * Accessor to get current language short description
     */
    public function getCurrentShortDescriptionAttribute()
    {
        return $this->getTranslatedAttribute('short_description');
    }

    /**
     * Helper method to get translated attribute
     */
    private function getTranslatedAttribute($attribute)
    {
        $lang = app()->getLocale();
        
        if (is_array($this->$attribute)) {
            return $this->{$attribute}[$lang] ?? $this->{$attribute}['en'] ?? '';
        }
        
        $decoded = json_decode($this->$attribute, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded[$lang] ?? $decoded['en'] ?? '';
        }
        
        return $this->$attribute;
    }
}