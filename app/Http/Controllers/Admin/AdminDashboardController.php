<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Note;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $profile = ProfileSetting::first();
        $totalProjects = Project::count();
        $totalTechStack = Skill::where('is_tech_stack', true)->count();
        $totalNotes = Note::count();
        $totalUnreadMessages = ContactMessage::where('is_read', false)->count();

        // 4 latest projects with technology relations
        $latestProjects = Project::with('technologies')
            ->orderByDesc('project_date')
            ->take(4)
            ->get();

        // 4 latest contact messages
        $latestMessages = ContactMessage::latest()
            ->take(4)
            ->get();

        // Trend data for 7 days (as in image_2.png)
        $chartData = [
            'labels' => ['23 Okt', '24 Okt', '25 Okt', '26 Okt', '27 Okt', '28 Okt', '29 Okt'],
            'values' => [6, 8, 7, 10, 8, 12, 16],
            'max' => 20,
        ];

        return view('admin.dashboard', compact(
            'profile',
            'totalProjects',
            'totalTechStack',
            'totalNotes',
            'totalUnreadMessages',
            'latestProjects',
            'latestMessages',
            'chartData'
        ));
    }
}
