<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class AboutCeo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'about_ceos';
    
    protected $fillable = [
        'title',
        'short_description',
        'image',
        'status',
        'order'
    ];

    protected $casts = [
        'title' => 'array',
        'short_description' => 'array'
    ];

    protected $folder = 'about_ceo';
    protected $prefix_path_image = '/uploads/about_ceo/';

    public function getFolderPath()
    {
        return public_path('uploads/about_ceo/');
    }

    public function getData()
    {
        return $this->orderBy('id', 'DESC')->paginate(10);
    }

    public function getRules()
    {
        return [
            'title.en' => 'required|string|max:225',
            'title.np' => 'nullable|string|max:225',
            'short_description.en' => 'required|string',
            'short_description.np' => 'nullable|string',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif|max:2048',
            'status' => 'nullable|boolean'
        ];
    }
    
    public function editRules()
    {
        return [
            'title.en' => 'required|string|max:225',
            'title.np' => 'nullable|string|max:225',
            'short_description.en' => 'required|string',
            'short_description.np' => 'nullable|string',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif|max:2048',
            'status' => 'nullable|boolean'
        ];
    }

    public function storeData(Request $request)
    {
        try {
            $this->title = [
                'en' => $request->input('title.en', ''),
                'np' => $request->input('title.np', '')
            ];
            
            $this->short_description = [
                'en' => $request->input('short_description.en', ''),
                'np' => $request->input('short_description.np', '')
            ];
            
            $this->status = $request->status ?? 1;
            $this->order = $request->order ?? 0;
            
            if ($request->hasFile('image')) {
                $this->image = $this->uploadImage($request);
            }
            
            $this->save();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function updateData(Request $request, $id)
    {
        try {
            $aboutCeo = $this->findOrFail($id);
            
            $aboutCeo->title = [
                'en' => $request->input('title.en', $aboutCeo->title['en'] ?? ''),
                'np' => $request->input('title.np', $aboutCeo->title['np'] ?? '')
            ];
            
            $aboutCeo->short_description = [
                'en' => $request->input('short_description.en', $aboutCeo->short_description['en'] ?? ''),
                'np' => $request->input('short_description.np', $aboutCeo->short_description['np'] ?? '')
            ];
            
            $aboutCeo->status = $request->status ?? $aboutCeo->status;
            $aboutCeo->order = $request->order ?? $aboutCeo->order;
            
            if ($request->hasFile('image')) {
                // Delete old image
                if ($aboutCeo->image && file_exists(public_path($aboutCeo->image))) {
                    unlink(public_path($aboutCeo->image));
                }
                $aboutCeo->image = $this->uploadImage($request);
            }
            
            $aboutCeo->save();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    protected function uploadImage($request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $folder_path = $this->getFolderPath();
            
            // Create directory if it doesn't exist
            if (!file_exists($folder_path)) {
                mkdir($folder_path, 0777, true);
            }
            
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($folder_path, $filename);
            
            return $this->prefix_path_image . $filename;
        }
        return null;
    }
}