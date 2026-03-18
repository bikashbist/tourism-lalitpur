<?php

namespace App\Models;

use App\Models\DM_BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use DB;
use Illuminate\Http\Exceptions\HttpResponseException;

class Banner extends DM_BaseModel
{
    use HasFactory, SoftDeletes;
    protected $panel;
    protected $base_route;
    protected $view_path;
    protected $model;
    protected $table = 'banners';
    protected $folder_path_image;
    protected $folder_path_file;
    protected $folder = 'banner';
    protected $prefix_path_image = '/upload_file/banner/';
    
    // Cast JSON fields
    protected $casts = [
        'title' => 'array',
        'title_second' => 'array',
        'description' => 'array'
    ];

    public function __construct()
    {
        $this->folder_path_image = getcwd() . DIRECTORY_SEPARATOR . 'upload_file' . DIRECTORY_SEPARATOR . $this->folder . DIRECTORY_SEPARATOR;
    }

    public function getData()
    {
        return $this->orderBy('id', 'ASC')->where('deleted_at', '=', null)->paginate();
    }

    public function getRules()
    {
        $rules = array(
            'title.en'      => 'required|string|max:225|min:5',
            'title.np'      => 'sometimes|string|max:225|min:5',
            'title_second.en' => 'sometimes|string|max:225',
            'title_second.np' => 'sometimes|string|max:225',
            'description.en' => 'sometimes',
            'description.np' => 'sometimes',
            'url'           => 'sometimes|max:225',
            'image'         => 'required|mimes:jpeg,jpg,png,gif|max:50000',
            'status'        => 'required|boolean'
        );
        return $rules;
    }
    
    public function editRules()
    {
        $rules = array(
            'title.en'      => 'required|string|max:225|min:5',
            'title.np'      => 'sometimes|string|max:225|min:5',
            'title_second.en' => 'sometimes|string|max:225',
            'title_second.np' => 'sometimes|string|max:225',
            'description.en' => 'sometimes',
            'description.np' => 'sometimes',
            'url'           => 'sometimes|max:225',
            'image'         => 'sometimes|mimes:jpeg,jpg,png,gif|max:50000',
            'status'        => 'required|boolean'
        );
        return $rules;
    }

    public function storeData(Request $request, $status, $rows)
    {
        try {
            $banner = new Banner;
            
            // Store multilingual fields as JSON
            $banner->title = [
                'en' => $request->title['en'] ?? '',
                'np' => $request->title['np'] ?? ''
            ];
            
            $banner->title_second = [
                'en' => $request->title_second['en'] ?? '',
                'np' => $request->title_second['np'] ?? ''
            ];
            
            $banner->description = [
                'en' => $request->description['en'] ?? '',
                'np' => $request->description['np'] ?? ''
            ];
            
            $banner->url = $request->url;
            $banner->status = $status;
            
            if ($request->hasFile('image')) {
                $banner->image = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'image', '', '');
            }
            
            $banner->save();
            return true;
        } catch (HttpResponseException $e) {
            return $e->getResponse();
        }
    }

    public function updateData(Request $request, $id, $status, $rows)
    {
        $banner = Banner::findOrFail($id);
        
        // Update multilingual fields as JSON
        $banner->title = [
            'en' => $request->title['en'] ?? ($banner->title['en'] ?? ''),
            'np' => $request->title['np'] ?? ($banner->title['np'] ?? '')
        ];
        
        $banner->title_second = [
            'en' => $request->title_second['en'] ?? ($banner->title_second['en'] ?? ''),
            'np' => $request->title_second['np'] ?? ($banner->title_second['np'] ?? '')
        ];
        
        $banner->description = [
            'en' => $request->description['en'] ?? ($banner->description['en'] ?? ''),
            'np' => $request->description['np'] ?? ($banner->description['np'] ?? '')
        ];
        
        $banner->url = $request->url;
        $banner->status = $status;
        
        if ($request->hasFile('image')) {
            $file_path = getcwd() . $banner->image;
            if (is_file($file_path)) {
                unlink($file_path);
            }
            $banner->image = parent::uploadImage($request, $this->folder_path_image, $this->prefix_path_image, 'image', '', '');
        }
        
        $banner->save();
        return true;
    }
}