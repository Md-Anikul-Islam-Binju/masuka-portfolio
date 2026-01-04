<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
//use Dotenv\Validator;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $users = User::where('id',1)->first();
        return view('admin.pages.sitesetting.index', compact('users'));
    }

    public function createOrUpdate(Request $request, $id = null)
    {
        $rules = [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'phone' => 'nullable|max:15',
            'current_designation'=> 'nullable',
            'address' => 'nullable|max:500',
            'father_name' => 'nullable|max:255',
            'mother_name' => 'nullable|max:255',
            'emergency_phone' => 'nullable|max:15',
            'national_id' => 'nullable|max:20',
            'blood_group' => 'nullable|max:10',
            'facebook_link' => 'nullable|url',
            'linkedin_link' => 'nullable|url',
            'website_link' => 'nullable|url',
            'cv_path'=> 'nullable|mimes:pdf,doc,docx',
            'details'=> 'nullable',
            'resume_path'=> 'nullable|mimes:pdf,doc,docx',
        ];

  $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Check if the user with the provided ID exists
        if ($id) {
            $user = User::findOrFail($id);
            $user->update($request->except([  'image','cv_path', 'resume_path'])); // Exclude image fields from update
        } else {
            $user = new User($request->except(keys: ['image','cv_path', 'resume_path'])); // Exclude image fields from creation
        }

         // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->file('image')->extension();
            $request->file('image')->move(public_path('images/user'), $imageName);
            $user->image = 'images/user/'.$imageName;
        }

        // Handle cv upload
        if ($request->hasFile('cv_path')) {
            $cv_pathName = time().'.'.$request->file('cv_path')->extension();
            $request->file('cv_path')->move(public_path('images/user'), $cv_pathName);
            $user->cv_path = 'images/user/'.$cv_pathName;
        }

        // Handle resume upload
        if ($request->hasFile('resume_path')) {
            $resume_pathName = time().'.'.$request->file('resume_path')->extension();
            $request->file('resume_path')->move(public_path('images/user'), $resume_pathName);
            $user->resume_path = 'images/user/'.$resume_pathName;
        }
        
        $user->save();
        $message = $id ? 'Site settings updated successfully!' : 'Site settings created successfully!';
        return redirect()->route('setting.index')->with('success', $message);
    }    
}
