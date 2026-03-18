<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Testimonial extends DM_BaseModel
{
    use HasFactory, SoftDeletes;

    protected $panel;
    protected $base_route;
    protected $view_path;
    protected $model;
    protected $table = 'testimonials';

    // Add JSON casting for multilingual fields
    protected $casts = [
        'name' => 'array',
        'position' => 'array',
        'description' => 'array'
    ];

    protected $fillable = [
        'name',
        'position',
        'description',
        'image',
        'status'
    ];

    protected $folder_path_image;
    protected $folder_path_file;
    protected $folder = 'testimonial';
    protected $prefix_path_image = '/upload_file/testimonial/';
    
    public function __construct() {
        $this->folder_path_image = getcwd() . DIRECTORY_SEPARATOR . 'upload_file' . DIRECTORY_SEPARATOR . $this->folder . DIRECTORY_SEPARATOR;
    }

    // Store data method
    public function storeData(Request $request, $name, $position, $description, $image, $status) {
        // Handle multilingual data
        $nameData = [
            'en' => $request->input('name.en', ''),
            'np' => $request->input('name.np', '')
        ];
        
        $positionData = [
            'en' => $request->input('position.en', ''),
            'np' => $request->input('position.np', '')
        ];
        
        $descriptionData = [
            'en' => $request->input('description.en', ''),
            'np' => $request->input('description.np', '')
        ];
        
        $testimonial = new Testimonial;
        $testimonial->name = json_encode($nameData);
        $testimonial->position = json_encode($positionData);
        $testimonial->description = json_encode($descriptionData);
        $testimonial->alt_text = $nameData['en'];
        $testimonial->status = $status;
        
        if($request->hasFile('image')){
            $testimonial->image = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'image', '', '');  
        }
        
        $testimonial->save();
        return true;
    }

    // Update data method
    public function updateData(Request $request, $id, $name, $position, $description, $image, $status) {
        $testimonial = Testimonial::findOrFail($id);
        
        // Get existing data
        $existingName = json_decode($testimonial->name, true) ?? ['en' => '', 'np' => ''];
        $existingPosition = json_decode($testimonial->position, true) ?? ['en' => '', 'np' => ''];
        $existingDescription = json_decode($testimonial->description, true) ?? ['en' => '', 'np' => ''];
        
        // Handle multilingual data - merge with existing
        $nameData = [
            'en' => $request->input('name.en', $existingName['en'] ?? ''),
            'np' => $request->input('name.np', $existingName['np'] ?? '')
        ];
        
        $positionData = [
            'en' => $request->input('position.en', $existingPosition['en'] ?? ''),
            'np' => $request->input('position.np', $existingPosition['np'] ?? '')
        ];
        
        $descriptionData = [
            'en' => $request->input('description.en', $existingDescription['en'] ?? ''),
            'np' => $request->input('description.np', $existingDescription['np'] ?? '')
        ];
        
        $testimonial->name = json_encode($nameData);
        $testimonial->position = json_encode($positionData);
        $testimonial->description = json_encode($descriptionData);
        $testimonial->alt_text = $nameData['en'];
        $testimonial->status = $status;
        
        if($request->hasFile('image')){
            $file_path = getcwd(). $testimonial->image;
            if(is_file($file_path)){
                unlink($file_path);
            }
            $testimonial->image = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'image', '', '');  
        }
        
        $testimonial->save();        
        return true;
    }
    
    // Accessor to get current language name
    public function getCurrentNameAttribute()
    {
        return $this->getTranslatedAttribute('name');
    }
    
    // Accessor to get current language position
    public function getCurrentPositionAttribute()
    {
        return $this->getTranslatedAttribute('position');
    }
    
    // Accessor to get current language description
    public function getCurrentDescriptionAttribute()
    {
        return $this->getTranslatedAttribute('description');
    }
    
    // Helper method to get translated attribute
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
    
    // Get all testimonials with current language
    public function getTranslatedTestimonials()
    {
        $testimonials = $this->all();
        foreach ($testimonials as $testimonial) {
            $testimonial->display_name = $testimonial->current_name;
            $testimonial->display_position = $testimonial->current_position;
            $testimonial->display_description = $testimonial->current_description;
        }
        return $testimonials;
    }
}