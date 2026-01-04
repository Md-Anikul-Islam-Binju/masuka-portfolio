<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;





class FrontendController extends Controller
{

    public function index()
    {
        $user = User::first();
        $services = Service::where('status', 'active')->get();
        $skills = Skill::where('status', 'active')->get();
        $educations = Education::where('status', 'active')->latest()->get();
        $experiences = Experience::where('status', 'active')->latest()->get();
        $projects = Project::where('status', 'active')->get();
        return view("frontend.home",compact('user', 'services', 'skills', 'educations', 'experiences', 'projects'));
    }

}
