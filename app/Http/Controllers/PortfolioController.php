<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Certification;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile        = Profile::first();
        $experiences    = Experience::orderBy('order')->get();
        $educations     = Education::orderBy('order')->get();
        $skills         = Skill::orderBy('category')->orderBy('order')->get();
        $projects       = Project::orderBy('order')->get();
        $certifications = Certification::orderBy('order')->get();

        return view('portfolio.index', compact(
            'profile', 'experiences', 'educations',
            'skills', 'projects', 'certifications'
        ));
    }
}