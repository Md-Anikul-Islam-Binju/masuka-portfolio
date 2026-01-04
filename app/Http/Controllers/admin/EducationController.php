<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index() 
    {
        $educations = Education::all();
        return view('admin.pages.education.index' ,compact('educations'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'institute_name' => 'required|max:255',
            'degree_name' => 'required|max:255',
            'department' => 'required|max:255',
            'result' => 'required|max:255',
            'passing_year' => 'required|max:255',
        ]);

        $education = new Education();
        $education->institute_name = $request->institute_name;
        $education->degree_name = $request->degree_name;
        $education->department = $request->department;
        $education->result = $request->result;
        $education->passing_year = $request->passing_year;
        $education->save();

        return redirect()->route('education.index')->with('success','');
    }



    // public function update(Request $request, $id)
    // {

    //     try {
    //         $request->validate([
    //             'institute_name' => 'required|max:255',
    //             'degree_name' => 'required|max:255',
    //             'department' => 'required|max:255',
    //             'result' => 'required|max:255',
    //             'passing_year' => 'required|max:255',
    //         ]);
    //         $education = Education::find($id);
    //         $education->institute_name = $request->institute_name;
    //         $education->degree_name = $request->degree_name;
    //         $education->department = $request->department;
    //         $education->result = $request->result;
    //         $education->passing_year = $request->passing_year;
    //          $education->status = $request->status;
    //         $education->save();
    //         return redirect()->route('education.index')->with('success','');
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
    //     }
    // }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
            'institute_name' => 'required|max:255',
            'degree_name' => 'required|max:255',
            'department' => 'required|max:255',
            'result' => 'required|max:255',
            'passing_year' => 'required|max:255',
        ]);

            $education = Education::find($id);
            $education->institute_name = $request->institute_name;
            $education->degree_name = $request->degree_name;
            $education->department = $request->department;
            $education->result = $request->result;
            $education->passing_year = $request->passing_year;
            $education->status = $request->status;
            $education->save();
 
          return redirect()->route('education.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }



    public function delete($id)
    {
        try {
            $education = Education::find($id);
            $education->delete();
            return redirect()->route('education.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
