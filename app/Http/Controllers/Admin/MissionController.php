<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use Illuminate\Http\Request;

class MissionController extends Controller
{
    public function index()
    {
        $_panel = 'Mission';
        $missions = Mission::latest()->get();
        return view('admin.mission.index', compact('missions', '_panel'));
    }

    public function create()
    {
        $_panel = 'Mission';
        return view('admin.mission.create', compact('_panel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:2048',
            'imagth' => 'nullable|image|max:2048',
            'short_description' => 'nullable',
        ]);

        $mission = new Mission();
        $mission->title = $request->title;
        $mission->short_description = $request->short_description;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = 'uploads/missions/';
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $mission->image = $path . $filename;
        }

        if ($request->hasFile('imagth')) {
            $file = $request->file('imagth');
            $path = 'uploads/missions/thumbnails/';
            $filename = time() . '_thumb_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $mission->imagth = $path . $filename;
        }

        $mission->save();
        return redirect()->route('admin.mission.index')->with('success', 'Mission created successfully.');
    }

    public function edit(Mission $mission)
    {
        $_panel = 'Mission';
        return view('admin.mission.edit', compact('mission', '_panel'));
    }

    public function update(Request $request, Mission $mission)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:2048',
            'imagth' => 'nullable|image|max:2048',
            'short_description' => 'nullable',
        ]);

        $mission->title = $request->title;
        $mission->short_description = $request->short_description;

        if ($request->hasFile('image')) {
            if ($mission->image && file_exists($mission->image)) {
                unlink($mission->image);
            }

            $file = $request->file('image');
            $path = 'uploads/missions/';
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $mission->image = $path . $filename;
        }

        if ($request->hasFile('imagth')) {
            if ($mission->imagth && file_exists($mission->imagth)) {
                unlink($mission->imagth);
            }

            $file = $request->file('imagth');
            $path = 'uploads/missions/thumbnails/';
            $filename = time() . '_thumb_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $mission->imagth = $path . $filename;
        }

        $mission->save();
        return redirect()->route('admin.mission.index')->with('success', 'Mission updated successfully.');
    }

    public function destroy(Mission $mission)
    {
        if ($mission->image && file_exists($mission->image)) {
            unlink($mission->image);
        }

        if ($mission->imagth && file_exists($mission->imagth)) {
            unlink($mission->imagth);
        }

        $mission->delete();
        return redirect()->route('admin.mission.index')->with('success', 'Mission deleted successfully.');
    }
}