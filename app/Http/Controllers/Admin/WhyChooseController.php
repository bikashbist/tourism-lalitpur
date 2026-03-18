<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyChoose;
use Illuminate\Http\Request;

class WhyChooseController extends Controller
{
    private $_base_route = 'admin.why-choose';
    private $_panel = 'Why Choose';

    public function index()
    {
        $whyChooses = WhyChoose::latest()->get();
        return view('admin.why-choose.index', [
            'whyChooses' => $whyChooses,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function create()
    {
        return view('admin.why-choose.create', [
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:2048',
            'short_description' => 'nullable',
        ]);

        $whyChoose = new WhyChoose();
        $whyChoose->title = $request->title;
        $whyChoose->short_description = $request->short_description;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = 'uploads/why-choose/';
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $whyChoose->image = $path . $filename;
        }

        $whyChoose->save();
        return redirect()->route($this->_base_route.'.index')->with('success', $this->_panel.' created successfully.');
    }

    public function edit(WhyChoose $whyChoose)
    {
        return view('admin.why-choose.edit', [
            'whyChoose' => $whyChoose,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function update(Request $request, WhyChoose $whyChoose)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:2048',
            'short_description' => 'nullable',
        ]);

        $whyChoose->title = $request->title;
        $whyChoose->short_description = $request->short_description;

        if ($request->hasFile('image')) {
            if ($whyChoose->image && file_exists($whyChoose->image)) {
                unlink($whyChoose->image);
            }

            $file = $request->file('image');
            $path = 'uploads/why-choose/';
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $whyChoose->image = $path . $filename;
        }

        $whyChoose->save();
        return redirect()->route($this->_base_route.'.index')->with('success', $this->_panel.' updated successfully.');
    }

    public function destroy(WhyChoose $whyChoose)
    {
        if ($whyChoose->image && file_exists($whyChoose->image)) {
            unlink($whyChoose->image);
        }

        $whyChoose->delete();
        return redirect()->route($this->_base_route.'.index')->with('success', $this->_panel.' deleted successfully.');
    }
}