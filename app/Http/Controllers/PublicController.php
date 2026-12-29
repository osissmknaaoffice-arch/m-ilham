<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Note;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $profile = ProfileSetting::first();
        $techStacks = Skill::where('is_tech_stack', true)->orderBy('sort_order')->get();
        $skillBars = Skill::where('is_skill_bar', true)->orderBy('sort_order')->get();
        $projects = Project::with('technologies')->where('is_featured', true)->orderBy('sort_order')->get();
        $experiences = Experience::orderBy('sort_order')->get();
        $educations = Education::orderBy('sort_order')->get();
        $certifications = Certification::orderBy('sort_order')->get();
        $notes = Note::with('category', 'tags')->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('welcome', compact(
            'profile',
            'techStacks',
            'skillBars',
            'projects',
            'experiences',
            'educations',
            'certifications',
            'notes'
        ));
    }
}
