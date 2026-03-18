<?php

namespace App\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Blog extends DM_BaseModel
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at', 'created_at'];

    protected $panel;
    protected $base_route;
    protected $view_path;
    protected $model;
    protected $table = 'blogs';
    protected $folder_path_image;
    protected $folder = 'blog';
    protected $prefix_path_image = '/upload_file/blog/';
    protected $prefix_path_images = '/upload_file/blog/images/';

    // Add JSON casting for multilingual fields
    protected $casts = [
        'title' => 'array',
        'short_description' => 'array'
    ];

    protected $fillable = [
        'title',
        'short_description',
        'order'
    ];


    public function __construct()
    {
        $this->folder_path_image = getcwd() . DIRECTORY_SEPARATOR . 'upload_file' . DIRECTORY_SEPARATOR . $this->folder . DIRECTORY_SEPARATOR;
        $this->folder_path_file = getcwd() . DIRECTORY_SEPARATOR . 'upload_file' . DIRECTORY_SEPARATOR . $this->folder . DIRECTORY_SEPARATOR . $this->file . DIRECTORY_SEPARATOR;
        $this->folder_path_images = getcwd() . DIRECTORY_SEPARATOR . 'upload_file' . DIRECTORY_SEPARATOR . 'blog' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR;
    }


    public function postCategory()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }
    
    public function postTypes()
    {
        return $this->belongsTo(Types::class, 'types_id');
    }

    public function LocationTypes()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
    
    public static function categoryBasedPost($category_id)
    {
        return self::where('category_id', $category_id)
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    //POST - Updated rules for multilingual
    public function getRules()
    {
        $rules = array(
            'title.en'                  => 'required|max:225',
            'title.np'                  => 'sometimes|max:225',
            'short_description.en'      => 'sometimes',
            'short_description.np'      => 'sometimes',
            'image'                     => 'sometimes|mimes:jpeg,jpg,png,gif,webp|max:50000',
            'status'                    => 'required|boolean'
        );
        return $rules;
    }
    
    //Page - Updated rules for multilingual
    public function getRulesPage()
    {
        $rules = array(
            'title.en'                  => 'required|max:225',
            'title.np'                  => 'sometimes|max:225',
            'short_description.en'      => 'sometimes',
            'short_description.np'      => 'sometimes',
            'image'                     => 'sometimes|mimes:jpeg,jpg,png,gif,webp|max:50000',
            'brochure'                  => 'sometimes|max:50000',
            'status'                    => 'required|boolean'
        );
        return $rules;
    }

    public function getData()
    {
        $data = Blog::where('deleted_at', '=', null)
            ->orderBy('created_at', 'DESC')->get();
        return $data;
    }
    
    public function getCategory()
    {
        $data = DB::table('blog_categories')->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();
        return $data;
    }

    public function storeData(Request $request, $category_id, $type, $status, $featured, $image, $publish_date, $thumbs_2, $images, $url)
    {
        $post_unique_id = uniqid(Auth::user()->id . '_');
        
        // Handle multilingual data
        $title = [
            'en' => $request->title['en'] ?? '',
            'np' => $request->title['np'] ?? ''
        ];
        
        $short_description = [
            'en' => $request->short_description['en'] ?? '',
            'np' => $request->short_description['np'] ?? ''
        ];
        
        if ($request->hasFile('image')) {
            $post_thumbnail = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'image');
        } else {
            $post_thumbnail = null;
        }
        
        // for thumbs_2
        if ($request->hasFile('thumbs_2')) {
            $post_thumbnail_2 = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'thumbs_2');
        } else {
            $post_thumbnail_2 = null;
        }

        if ($request->hasFile('images')) {
            $images = parent::uploadMultipleImages($request, $this->folder_path_images, $this->prefix_path_images, 'images', '', '');
            if (isset($images)) {
                foreach ($images as $file_row)
                    File::create([
                        'post_unique_id' => $post_unique_id,
                        'title' => json_encode($title), // Store multilingual title
                        'file' => $file_row,
                    ]);
            }
        }
        
        $posts[] = [
            'post_unique_id'                     => $post_unique_id,
            'category_id'                        => $category_id,
            'type'                               => $type,
            'title'                              => json_encode($title), // Store as JSON
            'slug'                               => Str::slug($title['en'] ?? ''),
            'thumbs'                             => $post_thumbnail,
            'short_description'                  => json_encode($short_description), // Store as JSON
            'publish_date'                       => $publish_date,
            'thumbs_2'                           => $post_thumbnail_2,
            'url'                                => $url,
            'status'                             => $status,
            'featured'                           => $featured,
            'created_at'                         => new DateTime(),
        ];
        
        if (Blog::insert($posts)) {
            return true;
        } else {
            return false;
        }
    }

    public function updateData(Request $request, $post_unique_id, $category_id, $type, $status, $featured, $image, $publish_date, $thumbs_2, $images, $url)
    {
        $blog = Blog::where('post_unique_id', '=', $post_unique_id)->first();
        
        // Handle multilingual data
        $title = [
            'en' => $request->title['en'] ?? ($blog->title['en'] ?? ''),
            'np' => $request->title['np'] ?? ($blog->title['np'] ?? '')
        ];
        
        $short_description = [
            'en' => $request->short_description['en'] ?? ($blog->short_description['en'] ?? ''),
            'np' => $request->short_description['np'] ?? ($blog->short_description['np'] ?? '')
        ];
        
        //for thumbnail
        if ($request->hasFile('image')) {
            $file_path = getcwd() . $blog->thumbs;
            if (is_file($file_path)) {
                unlink($file_path);
            }
            $blog->thumbs = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'image');
        }
        
        // for thumbs_2
        if ($request->hasFile('thumbs_2')) {
            $file_path = getcwd() . $blog->thumbs_2;
            if (is_file($file_path)) {
                unlink($file_path);
            }
            $blog->thumbs_2 = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'thumbs_2');
        }
        
        if ($request->hasFile('images')) {
            $images = parent::uploadMultipleImages($request, $this->folder_path_images, $this->prefix_path_images, 'images', '', '');
            if (isset($images)) {
                foreach ($images as $file_row)
                    File::create([
                        'post_unique_id' => $post_unique_id,
                        'title' => json_encode($title),
                        'file' => $file_row,
                    ]);
            }
        }
        
        $blog->category_id                          = $category_id;
        $blog->title                                = json_encode($title); // Update as JSON
        $blog->slug                                 = Str::slug($title['en'] ?? '');
        $blog->type                                 = $type;
        $blog->short_description                    = json_encode($short_description); // Update as JSON
        $blog->publish_date                         = $publish_date;
        $blog->url                                  = $url;
        $blog->status                               = $status;
        $blog->featured                             = $featured;
        $blog->updated_at                           = new DateTime();
        $blog->save();
        
        return true;
    }
    
    // Accessor to get current language title
    public function getCurrentTitleAttribute()
    {
        $lang = app()->getLocale();
        if (is_array($this->title)) {
            return $this->title[$lang] ?? $this->title['en'] ?? '';
        }
        
        $decoded = json_decode($this->title, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded[$lang] ?? $decoded['en'] ?? '';
        }
        
        return $this->title;
    }
    
    // Accessor to get current language description
    public function getCurrentShortDescriptionAttribute()
    {
        $lang = app()->getLocale();
        if (is_array($this->short_description)) {
            return $this->short_description[$lang] ?? $this->short_description['en'] ?? '';
        }
        
        $decoded = json_decode($this->short_description, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded[$lang] ?? $decoded['en'] ?? '';
        }
        
        return $this->short_description;
    }
}