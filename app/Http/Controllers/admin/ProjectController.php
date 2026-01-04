<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        return view('admin.pages.project.index', compact('projects'));
    }

    public function store(Request $request)
    {
        
        try {
          $validated = $request->validate([
            'title' => 'required|max:255',
            'project_link' => 'nullable|url',
            'details' => 'required|max:5000',
            'image'=> 'required|mimes:jpeg,png,jpg,webp',
           ]);

           $project = new Project();
           $project->title = $request->title;
           $project->project_link = $request->project_link;
           $project->details = $request->details;
          if ($request->image) {
                $file = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images/project'), $file);
                $project->image = $file;
            }
        
           $project->save();

           return redirect()->route('project.index')->with('success','');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

     public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
            'title' => 'required|max:255',
            'project_link'=> 'nullable|url',
            'details' => 'required',
            
        ]);

            $project = Project::find($id);
            $project->title = $request->title;
            $project->project_link = $request->project_link;
            $project->details = $request->details;
            $project->status = $request->status;
            if ($request->image) {
                $file = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images/project'), $file);
                $project->image = $file;
            }
            $project->save();
 
          return redirect()->route('project.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    public function delete($id) 
    {
         try {
            $project = project::find($id);
            $filePath = public_path('images/project/' . $project->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $project->delete();
            // Toastr::success('project Deleted Successfully', 'Success');
           return redirect()->route('project.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }

    }
}
