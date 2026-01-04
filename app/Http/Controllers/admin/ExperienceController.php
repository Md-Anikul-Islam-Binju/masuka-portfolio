<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::all();
        return view('admin.pages.experience.index', compact('experiences'));
    }

    public function store(Request $request)
    {
        
        try {
            $validated = $request->validate([
                'organization_name' => 'required|max:255',
                'designation' => 'required|max:255',
                'start_date' => 'required',
                'end_date' => 'nullable',
                'details' => 'required|max:5000',
            ]);

            $experience = new Experience();
            $experience->organization_name = $request->organization_name;
            $experience->designation = $request->designation;
            $experience->start_date = $request->start_date;
            $experience->end_date = $request->end_date;
            $experience->details = $request->details;


            $experience->save();

            return redirect()->route('experience.index')->with('success', 'Experience added successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

     public function update(Request $request, $id)
    {
        //dd($request->all());
        try {
            $validated = $request->validate([
                'organization_name' => 'required|max:255',
                'designation' => 'required|max:255',
                'start_date' => 'required',
                'end_date' => 'nullable',
                'details' => 'required|max:5000',
            ]);

            $experience = Experience::findOrFail($id);
            $experience->organization_name = $request->organization_name;
            $experience->designation = $request->designation;
            $experience->start_date = $request->start_date;
            $experience->end_date = $request->end_date;
            $experience->details = $request->details;
            $experience->status = $request->status; // Assuming status is also being updated
            $experience->save();

            return redirect()->route('experience.index')->with('success', 'Experience updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $experience = Experience::find($id);
            $experience->delete();
            return redirect()->route('experience.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }


}
