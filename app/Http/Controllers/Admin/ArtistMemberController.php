<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtistMember;
use Illuminate\Http\Request;

class ArtistMemberController extends Controller
{
    private $_base_route = 'admin.artist-members';
    private $_panel = 'Artist Members';

    public function index()
    {
        $members = ArtistMember::with('blog')
            ->orderBy('display_order', 'desc')
            ->get();
            
        return view('admin.artist_members.index', [
            'members' => $members,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function create()
    {
        return view('admin.artist_members.create', [
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'designation' => 'nullable|string|max:100',
            'blog_id' => 'nullable|exists:blogs,id',
            'image' => 'required|image|max:2048',
            'short_description' => 'required',
            'display_order' => 'nullable|integer',
            'status' => 'nullable'
        ]);

        $member = new ArtistMember();
        $member->title = $request->title;
        $member->designation = $request->designation;
        $member->blog_id = $request->blog_id;
        $member->short_description = $request->short_description;
        $member->display_order = $request->display_order ?? 0;
        $member->status = $request->has('status');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = 'uploads/artist_members/';
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $member->image = $path . $filename;
        }

        $member->save();

        return redirect()->route($this->_base_route.'.index')
            ->with('success', $this->_panel.' member created successfully.');
    }

    public function edit(ArtistMember $artist_member)
    {
        return view('admin.artist_members.edit', [
            'item' => $artist_member,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

public function update(Request $request, ArtistMember $artist_member)
{
    $request->validate([
        'title' => 'required',
        'designation' => 'nullable|string|max:100',
        'blog_id' => 'nullable|exists:blogs,id',
        'image' => 'nullable|image|max:2048',
        'short_description' => 'required',
        'display_order' => 'nullable|integer',
        'status' => 'nullable',
        'remove_image' => 'nullable'
    ]);

    try {
        $artist_member->fill([
            'title' => $request->title,
            'designation' => $request->designation,
            'blog_id' => $request->blog_id,
            'short_description' => $request->short_description,
            'display_order' => $request->display_order ?? 0,
            'status' => $request->has('status'),
        ]);

        $uploadPath = 'uploads/artist_members/';

        // Remove image if requested
        if ($request->has('remove_image') && $artist_member->image) {
            $existingPath = $artist_member->image;
            if (file_exists($existingPath)) {
                unlink($existingPath);
            }
            $artist_member->image = null;
        }

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Remove old image
            if ($artist_member->image && file_exists($artist_member->image)) {
                unlink($artist_member->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($uploadPath, $filename);
            $artist_member->image = $uploadPath . $filename;
        }

        $artist_member->save();

        return redirect()->route($this->_base_route . '.index')
            ->with('success', $this->_panel . ' updated successfully.');

    } catch (\Exception $e) {
        return back()->withInput()
            ->with('error', 'Error updating member: ' . $e->getMessage());
    }
}


    public function destroy(ArtistMember $artist_member)
    {
        if ($artist_member->image && file_exists($artist_member->image)) {
            unlink($artist_member->image);
        }

        $artist_member->delete();

        return redirect()->route($this->_base_route.'.index')
            ->with('success', $this->_panel.' member deleted successfully.');
    }
}