<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Services extends DM_BaseModel
{
    use HasFactory, SoftDeletes;

    protected $panel;
    protected $base_route;
    protected $view_path;
    protected $model;
    protected $table = 'services';

    // Add JSON casting for multilingual fields
    protected $casts = [
        'title' => 'array',
        'description' => 'array'
    ];

    protected $fillable = [
        'title',
        'description',
        'image',
        'status'
    ];

    protected $folder_path_image;
    protected $folder_path_images;
    protected $folder_path_file;
    protected $folder = 'services';
    protected $images = 'services/images';
    protected $prefix_path_image = '/upload_file/services/';
    protected $prefix_path_images = '/upload_file/services/images/';

    public function __construct()
    {
        $this->folder_path_image = getcwd() . DIRECTORY_SEPARATOR . 'upload_file' . DIRECTORY_SEPARATOR . $this->folder . DIRECTORY_SEPARATOR;
        $this->folder_path_images = getcwd() . DIRECTORY_SEPARATOR . 'upload_file' . DIRECTORY_SEPARATOR . $this->images . DIRECTORY_SEPARATOR;
    }

    // Store data method
    public function storeData(Request $request, $title, $description, $image, $images, $status)
    {
        // Handle multilingual data
        $titleData = [
            'en' => $request->input('title.en', ''),
            'np' => $request->input('title.np', '')
        ];
        
        $descriptionData = [
            'en' => $request->input('description.en', ''),
            'np' => $request->input('description.np', '')
        ];
        
        $model = new Services;
        $model->title = json_encode($titleData);
        $model->description = json_encode($descriptionData);
        $model->status = $status;
        
        if ($request->hasFile('image')) {
            $model->image = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'image', '', '');
        }
        
        $model->save();
        
        if ($request->hasFile('images')) {
            $images = parent::uploadMultipleImages($request, $this->folder_path_images, $this->prefix_path_images, 'images', '', '');
            if (isset($images)) {
                foreach ($images as $file_row)
                    File::create([
                        'service_id' => $model->id,
                        'title' => json_encode($titleData), // Store multilingual title
                        'file' => $file_row,
                    ]);
            }
        }

        return true;
    }

    // Update data method
    public function updateData(Request $request, $id, $title, $description, $image, $images, $status)
    {
        $model = Services::findOrFail($id);
        
        // Get existing data
        $existingTitle = json_decode($model->title, true) ?? ['en' => '', 'np' => ''];
        $existingDescription = json_decode($model->description, true) ?? ['en' => '', 'np' => ''];
        
        // Handle multilingual data - merge with existing
        $titleData = [
            'en' => $request->input('title.en', $existingTitle['en'] ?? ''),
            'np' => $request->input('title.np', $existingTitle['np'] ?? '')
        ];
        
        $descriptionData = [
            'en' => $request->input('description.en', $existingDescription['en'] ?? ''),
            'np' => $request->input('description.np', $existingDescription['np'] ?? '')
        ];
        
        $model->title = json_encode($titleData);
        $model->description = json_encode($descriptionData);
        $model->status = $status;
        
        if ($request->hasFile('image')) {
            $file_path = getcwd() . $model->image;
            if (is_file($file_path)) {
                unlink($file_path);
            }
            $model->image = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'image', '', '');
        }
        
        $success = $model->save();
        
        if ($request->hasFile('images')) {
            $images = parent::uploadMultipleImages($request, $this->folder_path_images, $this->prefix_path_images, 'images', '', '');
            if (isset($images)) {
                foreach ($images as $file_row)
                    File::create([
                        'service_id' => $model->id,
                        'title' => json_encode($titleData),
                        'file' => $file_row,
                    ]);
            }
        }
        return true;
    }
    
    // Accessor to get current language title
    public function getCurrentTitleAttribute()
    {
        return $this->getTranslatedAttribute('title');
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
    
    // Relationship with files
    public function files()
    {
        return $this->hasMany(File::class, 'service_id');
    }
}