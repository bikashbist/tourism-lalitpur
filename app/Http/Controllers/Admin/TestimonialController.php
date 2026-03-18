<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends DM_BaseController
{
    protected $panel = 'Testimonial';
    protected $base_route = 'admin.testimonial';
    protected $view_path = 'admin.testimonial';
    protected $model;
    protected $table;

    public function __construct(Testimonial $model)
    {
        $this->model = $model;
    }
    
    // Index page - showing all testimonials
    public function index()
    {
        // Use the accessor to get translated content
        $data['rows'] = $this->model->all();
        return view(parent::loadView($this->view_path . '.index'), compact('data'));
    }
    
    // Create form page
    public function create()
    {
        return view(parent::loadView($this->view_path . '.create'));
    }

    // Store new testimonial
    public function store(Request $request)
    {
        // Updated validation for multilingual fields
        $request->validate([
            'name.en'      => 'required|max:225',
            'name.np'      => 'sometimes|max:225',
            'position.en'  => 'sometimes|max:225',
            'position.np'  => 'sometimes|max:225',
            'image'        => 'required|mimes:jpeg,jpg,png,gif,webp|max:50000',
            'status'       => 'required|boolean'
        ]);

        if ($this->model->storeData($request, $request->name, $request->position, $request->description, $request->image, $request->status)) {
            session()->flash('alert-success', $this->panel . ' Successfully Added!');
        } else {
            session()->flash('alert-danger', $this->panel . ' could not be Added');
        }
        return redirect()->route($this->base_route . '.index');
    }

    // Edit form page
    public function edit($id)
    {
        $data['rows'] = $this->model::where('id', '=', $id)->first();
        
        // Decode JSON data for the view if it exists
        if ($data['rows']) {
            // Decode name JSON
            $nameData = json_decode($data['rows']->name, true) ?? ['en' => '', 'np' => ''];
            $data['nameData'] = $nameData;
            
            // Decode position JSON
            $positionData = json_decode($data['rows']->position, true) ?? ['en' => '', 'np' => ''];
            $data['positionData'] = $positionData;
            
            // Decode description JSON
            $descriptionData = json_decode($data['rows']->description, true) ?? ['en' => '', 'np' => ''];
            $data['descriptionData'] = $descriptionData;
        }
        
        return view(parent::loadView($this->view_path . '.edit'), compact('data'));
    }

    // Update testimonial
    public function update(Request $request, $id)
    {
        // Updated validation for multilingual fields
        $request->validate([
            'name.en'      => 'required|max:225',
            'name.np'      => 'sometimes|max:225',
            'position.en'  => 'sometimes|max:225',
            'position.np'  => 'sometimes|max:225',
            'image'        => 'sometimes|mimes:jpeg,jpg,png,gif,webp|max:50000',
            'status'       => 'required|boolean'
        ]);
        
        if ($this->model->updateData($request, $id, $request->name, $request->position, $request->description, $request->image, $request->status)) {
            session()->flash('alert-success', $this->panel . ' Successfully Updated!');
        } else {
            session()->flash('alert-danger', $this->panel . ' could not be Updated');
        }
        return redirect()->route($this->base_route . '.index');
    }

    // Soft delete
    public function destroy(Request $request, $id)
    {
        $data = $this->model->findOrFail($id);
        if (!$data) {
            $request->session()->flash('success_message', $this->panel . ' does not exist.');
            return redirect()->route($this->base_route);
        }
        $data->delete();
        session()->flash('alert-success', $this->panel . ' Successfully Deleted!');
        return redirect()->route($this->base_route . '.index');
    }

    // Show deleted items
    public function deletedPost()
    {
        $data['rows'] = $this->model->onlyTrashed()->get();
        return view(parent::loadView($this->view_path . '.deleted'), compact('data'));
    }

    // Restore soft deleted item
    public function restore($id)
    {
        $row = $this->model::withTrashed()->where('id', '=', $id)->first();
        if ($row) {
            $row->restore();
            session()->flash('alert-success', $this->panel . ' Successfully Restored!');
        }
        return redirect()->route($this->base_route . '.deleted');
    }

    // Permanent delete
    public function permanentDelete($id)
    {
        $row = $this->model::withTrashed()->findOrFail($id);
        $file_path = getcwd() . $row->image;
        
        if (is_file($file_path)) {
            unlink($file_path);
        }
        
        $row->forceDelete();
        session()->flash('alert-success', $this->panel . ' Permanently Deleted!');
        return redirect()->route($this->base_route . '.deleted');
    }
}