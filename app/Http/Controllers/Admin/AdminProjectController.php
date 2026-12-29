<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('technologies')->orderBy('sort_order')->orderByDesc('id')->get();
        $skills = Skill::orderBy('name')->get();
        $unreadMessagesCount = ContactMessage::where('is_read', false)->count();

        return view('admin.projects.index', compact('projects', 'skills', 'unreadMessagesCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'client_name' => 'nullable|string|max:255',
            'project_date' => 'nullable|date',
            'demo_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:skills,id',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['is_featured'] = $request->has('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $project = Project::create($validated);

        if ($request->has('technologies')) {
            $project->technologies()->sync($request->input('technologies'));
        }

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Proyek baru berhasil ditambahkan!',
                'redirect' => route('admin.projects.index'),
            ]);
        }

        return redirect()->route('admin.projects.index')->with('success', 'Proyek baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'client_name' => 'nullable|string|max:255',
            'project_date' => 'nullable|date',
            'demo_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:skills,id',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? $project->sort_order;

        $project->update($validated);

        if ($request->has('technologies')) {
            $project->technologies()->sync($request->input('technologies'));
        } else {
            $project->technologies()->detach();
        }

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data proyek berhasil diperbarui!',
                'redirect' => route('admin.projects.index'),
            ]);
        }

        return redirect()->route('admin.projects.index')->with('success', 'Data proyek berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->technologies()->detach();
        $project->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Proyek berhasil dihapus!',
        ]);
    }
}
