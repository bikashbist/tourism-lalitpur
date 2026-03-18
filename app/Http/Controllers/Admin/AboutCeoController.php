<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutCeo;
use Illuminate\Http\Request;

class AboutCeoController extends Controller
{
    private $_base_route = 'admin.about-ceo';
    private $_panel = 'About CEO';

    public function index()
    {
        $aboutCeos = AboutCeo::latest()->get();
        return view('admin.about_ceo.index', [
            'aboutCeos' => $aboutCeos,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function create()
    {
        return view('admin.about_ceo.create', [
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function store(Request $request)
    {
        $request->validate((new AboutCeo())->getRules());

        $aboutCeo = new AboutCeo();
        if ($aboutCeo->storeData($request)) {
            return redirect()->route($this->_base_route . '.index')
                ->with('success', $this->_panel . ' created successfully.');
        }
        return redirect()->back()
            ->with('error', 'Something went wrong. Please try again.')
            ->withInput();
    }

    public function edit($id)
    {
        $aboutCeo = AboutCeo::findOrFail($id);
        return view('admin.about_ceo.edit', [
            'aboutCeo' => $aboutCeo,
            '_panel' => $this->_panel,
            '_base_route' => $this->_base_route
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate((new AboutCeo())->editRules());

        $aboutCeo = AboutCeo::findOrFail($id);
        if ($aboutCeo->updateData($request, $id)) {
            return redirect()->route($this->_base_route . '.index')
                ->with('success', $this->_panel . ' updated successfully.');
        }
        return redirect()->back()
            ->with('error', 'Something went wrong. Please try again.')
            ->withInput();
    }

    public function destroy($id)
    {
        $aboutCeo = AboutCeo::findOrFail($id);
        
        if ($aboutCeo->image && file_exists(public_path($aboutCeo->image))) {
            unlink(public_path($aboutCeo->image));
        }

        $aboutCeo->delete();
        return redirect()->route($this->_base_route . '.index')
            ->with('success', $this->_panel . ' deleted successfully.');
    }
}