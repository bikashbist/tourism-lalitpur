<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurTeam;
use Illuminate\Http\Request;

class OurTeamController extends Controller
{
    private $_base_route = 'admin.our-team';
    private $_panel = 'Our Team';

    public function index()
    {
        $teams = OurTeam::orderBy('display_order', 'desc')->get();
        return view('admin.our_team.index', [
            'teams' => $teams,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function create()
    {
        return view('admin.our_team.create', [
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function store(Request $request)
    {
        // Updated validation for multilingual fields
        $request->validate([
            'title.en' => 'required|string|max:255',
            'title.np' => 'sometimes|string|max:255',
            'designation.en' => 'nullable|string|max:100',
            'designation.np' => 'sometimes|string|max:100',
            'short_description.en' => 'required',
            'short_description.np' => 'sometimes',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'display_order' => 'nullable|integer',
            'status' => 'nullable'
        ]);

        $team = new OurTeam();
        
        // Handle multilingual data
        $titleData = [
            'en' => $request->input('title.en', ''),
            'np' => $request->input('title.np', '')
        ];
        
        $designationData = [
            'en' => $request->input('designation.en', ''),
            'np' => $request->input('designation.np', '')
        ];
        
        $shortDescriptionData = [
            'en' => $request->input('short_description.en', ''),
            'np' => $request->input('short_description.np', '')
        ];
        
        $team->title = json_encode($titleData);
        $team->designation = json_encode($designationData);
        $team->short_description = json_encode($shortDescriptionData);
        $team->display_order = $request->display_order ?? 0;
        $team->status = $request->has('status');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = 'uploads/our_team/';
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $filename);
            $team->image = $path . $filename;
        }

        $team->save();

        return redirect()->route($this->_base_route.'.index')
            ->with('success', $this->_panel.' member created successfully.');
    }

    public function edit(OurTeam $team)
    {
        // Decode JSON data for the view
        $titleData = json_decode($team->title, true) ?? ['en' => '', 'np' => ''];
        $designationData = json_decode($team->designation, true) ?? ['en' => '', 'np' => ''];
        $shortDescriptionData = json_decode($team->short_description, true) ?? ['en' => '', 'np' => ''];
        
        return view('admin.our_team.edit', [
            'team' => $team,
            'titleData' => $titleData,
            'designationData' => $designationData,
            'shortDescriptionData' => $shortDescriptionData,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function update(Request $request, OurTeam $team)
    {
        // Updated validation for multilingual fields
        $request->validate([
            'title.en' => 'required|string|max:255',
            'title.np' => 'sometimes|string|max:255',
            'designation.en' => 'nullable|string|max:100',
            'designation.np' => 'sometimes|string|max:100',
            'short_description.en' => 'required',
            'short_description.np' => 'sometimes',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'display_order' => 'nullable|integer',
            'status' => 'nullable',
            'remove_image' => 'nullable'
        ]);

        try {
            // Get existing data
            $existingTitle = json_decode($team->title, true) ?? ['en' => '', 'np' => ''];
            $existingDesignation = json_decode($team->designation, true) ?? ['en' => '', 'np' => ''];
            $existingShortDescription = json_decode($team->short_description, true) ?? ['en' => '', 'np' => ''];
            
            // Handle multilingual data - merge with existing
            $titleData = [
                'en' => $request->input('title.en', $existingTitle['en'] ?? ''),
                'np' => $request->input('title.np', $existingTitle['np'] ?? '')
            ];
            
            $designationData = [
                'en' => $request->input('designation.en', $existingDesignation['en'] ?? ''),
                'np' => $request->input('designation.np', $existingDesignation['np'] ?? '')
            ];
            
            $shortDescriptionData = [
                'en' => $request->input('short_description.en', $existingShortDescription['en'] ?? ''),
                'np' => $request->input('short_description.np', $existingShortDescription['np'] ?? '')
            ];
            
            $team->title = json_encode($titleData);
            $team->designation = json_encode($designationData);
            $team->short_description = json_encode($shortDescriptionData);
            $team->display_order = $request->display_order ?? 0;
            $team->status = $request->has('status');

            // Remove image if requested
            if ($request->has('remove_image') && $team->image) {
                if (file_exists($team->image)) {
                    unlink($team->image);
                }
                $team->image = null;
            }

            // Upload new image
            if ($request->hasFile('image')) {
                if ($team->image && file_exists($team->image)) {
                    unlink($team->image);
                }

                $file = $request->file('image');
                $path = 'uploads/our_team/';
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move($path, $filename);
                $team->image = $path . $filename;
            }

            $team->save();

            return redirect()->route($this->_base_route.'.index')
                ->with('success', $this->_panel.' updated successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error updating member: '.$e->getMessage());
        }
    }

    public function destroy(OurTeam $team)
    {
        if ($team->image && file_exists($team->image)) {
            unlink($team->image);
        }

        $team->delete();

        return redirect()->route($this->_base_route.'.index')
            ->with('success', $this->_panel.' member deleted successfully.');
    }
}