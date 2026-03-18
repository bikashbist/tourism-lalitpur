<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventUnforgatable;
use Illuminate\Http\Request;

class EventUnforgatableController extends Controller
{
    private $_base_route = 'admin.event-unforgatable';
    private $_panel = 'Event Unforgatable';

    public function index()
    {
        $EventUnforgatables = EventUnforgatable::latest()->get();
        return view('admin.event-unforgatable.index', [
            'EventUnforgatables' => $EventUnforgatables,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function create()
    {
        return view('admin.event-unforgatable.create', [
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

        $EventUnforgatable = new EventUnforgatable();
        $EventUnforgatable->title = $request->title;
        $EventUnforgatable->short_description = $request->short_description;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = 'uploads/event-unforgatable/';
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $EventUnforgatable->image = $path . $filename;
        }

        $EventUnforgatable->save();
        return redirect()->route($this->_base_route.'.index')->with('success', $this->_panel.' created successfully.');
    }

    public function edit(EventUnforgatable $EventUnforgatable)
    {
        return view('admin.event-unforgatable.edit', [
            'EventUnforgatable' => $EventUnforgatable,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function update(Request $request, EventUnforgatable $EventUnforgatable)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:2048',
            'short_description' => 'nullable',
        ]);

        $EventUnforgatable->title = $request->title;
        $EventUnforgatable->short_description = $request->short_description;

        if ($request->hasFile('image')) {
            if ($EventUnforgatable->image && file_exists($EventUnforgatable->image)) {
                unlink($EventUnforgatable->image);
            }

            $file = $request->file('image');
            $path = 'uploads/event-unforgatable/';
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $EventUnforgatable->image = $path . $filename;
        }

        $EventUnforgatable->save();
        return redirect()->route($this->_base_route.'.index')->with('success', $this->_panel.' updated successfully.');
    }

    public function destroy(EventUnforgatable $EventUnforgatable)
    {
        if ($EventUnforgatable->image && file_exists($EventUnforgatable->image)) {
            unlink($EventUnforgatable->image);
        }

        $EventUnforgatable->delete();
        return redirect()->route($this->_base_route.'.index')->with('success', $this->_panel.' deleted successfully.');
    }
}
