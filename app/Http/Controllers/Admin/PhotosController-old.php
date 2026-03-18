<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photos;
use Illuminate\Http\Request;

class PhotosController extends DM_BaseController
{
     protected $panel = 'Photos';
    protected $base_route = 'admin.photos';
    protected $view_path = 'admin.photos';
    protected $model;
    protected $table;
    protected $folder = 'photos';
    protected $image_prefix_path = '/upload_file/photos/';
    protected $image_name = 'file';
    protected $folder_path;

    public function __construct(Photos $model)
    {
        $this->model = $model;
        $this->folder_path = getcwd() . DIRECTORY_SEPARATOR . 'upload_file' . DIRECTORY_SEPARATOR .  $this->folder . DIRECTORY_SEPARATOR;
    }
  
    public function index($album_id = null)
    {
        if ($album_id) {
            $data['rows'] = $this->model::where('album_id', $album_id)->get();
        } else {
            $data['rows'] = $this->model::all();
        }
        return view(parent::loadView($this->view_path . '.index'), compact('data', 'album_id'));
    }

    public function create($id)
    {
        return view(parent::loadView($this->view_path . '.create'), compact('id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpeg,jpg,png,gif|max:50000',
        ]);
        
        $image_path = '';
        if ($file = $request->hasFile('file')) {
            $image_path = parent::uploadImage($request, $this->folder_path, $this->image_prefix_path, $this->image_name, '');
        }

        $row = $this->model;
        $row->image = $image_path;
        $row->album_id = $request->album_id;
       
        $row->save();

        return redirect()->route('admin.photos.index', $request->album_id)
                         ->with('success', 'Photo uploaded successfully');
    }

    public function edit($id)
    {
        $data['row'] = $this->model::findOrFail($id);
        return view(parent::loadView($this->view_path . '.edit'), compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
         
            'image' => 'sometimes|mimes:jpeg,jpg,png,gif|max:50000',
        ]);

        $photo = $this->model::findOrFail($id);
        
        // Update image if new one is uploaded
        if ($request->hasFile('image')) {
            // Delete old image
            if ($photo->image) {
                $old_image_path = getcwd() . $photo->image;
                if (is_file($old_image_path)) {
                    unlink($old_image_path);
                }
            }
            
            // Upload new image
            $image_path = parent::uploadImage($request, $this->folder_path, $this->image_prefix_path, 'image', '');
            $photo->image = $image_path;
        }
        
        // Update caption
    
        
      
        
        $photo->save();

        return redirect()->route('admin.photos.index', $photo->album_id)
                         ->with('success', $this->panel . ' Successfully Updated!');
    }

    public function destroy($id)
    {
        $photo = $this->model::findOrFail($id);
        $album_id = $photo->album_id;
        
        // Delete image file
        if ($photo->image) {
            $image_path = getcwd() . $photo->image;
            if (is_file($image_path)) {
                unlink($image_path);
            }
        }
        
        // Delete record
        $photo->delete();
        
        return redirect()->route('admin.photos.index', $album_id)
                         ->with('success', $this->panel . ' deleted successfully');
    }



    public function deletedPost()
    {
        $data['rows'] = $this->model->where('deleted_at', '!=', null)->get();
        return view(parent::loadView($this->view_path . '.deleted'), compact('data'));
    }


    public function restore($id)
    {
        $data = $this->model::where('id', '=', $id)->get();
        foreach ($data as $row) {
            $row->deleted_at = null;
            $row->save();
        }
    }

    public function permanentDelete($id)
    {
        $row = $this->model::findOrFail($id);
        $file_path = getcwd() . $row->image;
        // dd($file_path);
        if (is_file($file_path)) {
            unlink($file_path);
        }
        foreach ($row as $row) {
            $this->model::where('id', '=', $id)->delete();
        }
    }

    public function destroyFile($id)
    {
        dd('test');
        $this->tracker;
        $row = $this->file_model::findOrFail($id);
        $file_path = getcwd() . $row->file;
        if (is_file($file_path)) {
            unlink($file_path);
        }
        $data = $this->file_model::destroy($id);
    }
}
