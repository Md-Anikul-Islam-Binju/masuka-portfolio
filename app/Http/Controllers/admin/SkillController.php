<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::all();
        return view('admin.pages.skill.index' , compact('skills'));
    }

    public function store(Request $request)
    {
    
        try {
          $validated = $request->validate([
            'name' => 'required|max:255',
            'skill_performance' => 'required',
            'color_code'=> 'required',
           ]);

           $skill = new skill();
           $skill->name = $request->name;
           $skill->skill_performance = $request->skill_performance;
           $skill->color_code = $request->color_code;
           $skill->save();

           return redirect()->route('skill.index')->with('success','');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    public function update(Request $request, $id)
    {
       // dd($request->all());
         
        try {
            $validated = $request->validate([
            'name' => 'required|max:255',
            'skill_performance' => 'required',
            'color_code'=> 'required',
            
        ]);

            $skill = skill::find($id);
            $skill->name = $request->name;
            $skill->skill_performance = $request->skill_performance;
            $skill->color_code = $request->color_code;
            $skill->status = $request->status;
            $skill->save();
 
          return redirect()->route('skill.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function delete($id) 
    {
         try {
            $skill = skill::find($id);
            $skill->delete();
            // Toastr::success('skill Deleted Successfully', 'Success');
           return redirect()->route('skill.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }

    }

}

