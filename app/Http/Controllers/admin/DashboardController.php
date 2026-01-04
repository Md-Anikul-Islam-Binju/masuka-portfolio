<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Project;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalService = Service::where('status', 1)->count();
        $totalSkil = Skill::where('status',1)->count();
        $totalEducation = Education::where('status',1)->count();
        $totalProject = Project::where('status',1)->count();
        return view('admin.dashboard', compact('totalService','totalSkil','totalEducation','totalProject'));
    }
}
