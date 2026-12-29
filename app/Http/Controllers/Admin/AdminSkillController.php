<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Skill;
use Illuminate\Http\Request;

class AdminSkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('sort_order')->orderBy('name')->get();
        $unreadMessagesCount = ContactMessage::where('is_read', false)->count();

        return view('admin.skills.index', compact('skills', 'unreadMessagesCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'proficiency_percentage' => 'required|integer|min:0|max:100',
            'is_tech_stack' => 'nullable|boolean',
            'is_skill_bar' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_tech_stack'] = $request->has('is_tech_stack');
        $validated['is_skill_bar'] = $request->has('is_skill_bar');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Skill::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Skill / Tech Stack berhasil ditambahkan!',
                'redirect' => route('admin.skills.index'),
            ]);
        }

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $skill = Skill::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'proficiency_percentage' => 'required|integer|min:0|max:100',
            'is_tech_stack' => 'nullable|boolean',
            'is_skill_bar' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_tech_stack'] = $request->has('is_tech_stack');
        $validated['is_skill_bar'] = $request->has('is_skill_bar');
        $validated['sort_order'] = $validated['sort_order'] ?? $skill->sort_order;

        $skill->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Skill / Tech Stack berhasil diperbarui!',
                'redirect' => route('admin.skills.index'),
            ]);
        }

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $skill = Skill::findOrFail($id);
        $skill->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Skill berhasil dihapus!',
        ]);
    }
}
