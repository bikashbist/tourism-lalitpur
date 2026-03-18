<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Services;
use Illuminate\Http\Request;

class ServicesController extends DM_BaseController
{
    protected $panel = 'Services';
    protected $base_route = 'admin.services';
    protected $view_path = 'admin.services';
    protected $model;
    protected $table;
    protected $file;

    public function __construct(Services $model, File $file)
    {
        $this->model = $model;
        $this->file = $file;
    }
    
    public function index()
    {
        $data['rows'] = $this->model->orderBy('id', 'desc')->get();
        return view(parent::loadView($this->view_path . '.index'), compact('data'));
    }
    
    public function create()
    {
        return view(parent::loadView($this->view_path . '.create'));
    }

    public function store(Request $request)
    {
        // Updated validation for multilingual fields
        $request->validate([
            'title.en'       => 'required|max:225',
            'title.np'       => 'sometimes|max:225',
            'description.en' => 'required',
            'description.np' => 'sometimes',
            'image'          => 'required|mimes:jpeg,jpg,png,gif,webp|max:50000',
            'status'         => 'required|boolean'
        ]);

        if ($this->model->storeData($request, $request->title, $request->description, $request->image, $request->images, $request->status)) {
            session()->flash('alert-success', $this->panel . ' Successfully Added!');
        } else {
            session()->flash('alert-danger', $this->panel . ' could not be Added');
        }
        return redirect()->route($this->base_route . '.index');
    }

    public function edit($id)
    {
        $data['rows'] = $this->model::where('id', '=', $id)->first();
        $data['file'] = File::where('service_id', '=', $id)->get();
        
        // Decode JSON data for the view if it exists
        if ($data['rows']) {
            // Decode title JSON
            $titleData = json_decode($data['rows']->title, true) ?? ['en' => '', 'np' => ''];
            $data['titleData'] = $titleData;
            
            // Decode description JSON
            $descriptionData = json_decode($data['rows']->description, true) ?? ['en' => '', 'np' => ''];
            $data['descriptionData'] = $descriptionData;
        }
        
        return view(parent::loadView($this->view_path . '.edit'), compact('data'));
    }

    public function update(Request $request, $id)
    {
        // Updated validation for multilingual fields
        $request->validate([
            'title.en'       => 'required|max:225',
            'title.np'       => 'sometimes|max:225',
            'description.en' => 'required',
            'description.np' => 'sometimes',
            'image'          => 'sometimes|mimes:jpeg,jpg,png,gif,webp|max:50000',
            'status'         => 'required|boolean'
        ]);

        if ($this->model->updateData($request, $id, $request->title, $request->description, $request->image, $request->images, $request->status)) {
            session()->flash('alert-success', $this->panel . ' Successfully Updated!');
        } else {
            session()->flash('alert-danger', $this->panel . ' could not be Updated');
        }
        return redirect()->route($this->base_route . '.index');
    }

    public function destroy(Request $request, $id)
    {
        $row = $this->model::findOrFail($id);
        $file_path = getcwd() . $row->image;
        
        if (is_file($file_path)) {
            unlink($file_path);
        }
        
        // Delete associated files
        $files = File::where('service_id', $id)->get();
        foreach ($files as $file) {
            $file_path = getcwd() . $file->file;
            if (is_file($file_path)) {
                unlink($file_path);
            }
            $file->delete();
        }
        
        $row->delete();
        
        session()->flash('alert-success', $this->panel . ' Successfully Deleted!');
        return redirect()->route($this->base_route . '.index');
    }

    public function destroyFile($id)
    {
        $row = $this->file::findOrFail($id);
        $file_path = getcwd() . $row->file;
        
        if (is_file($file_path)) {
            unlink($file_path);
        }
        
        $row->delete();
        
        return response()->json(['success' => 'File deleted successfully']);
    }
}