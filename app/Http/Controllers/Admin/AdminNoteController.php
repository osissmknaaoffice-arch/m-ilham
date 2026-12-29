<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminNoteController extends Controller
{
    public function index()
    {
        $notes = Note::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();
        $unreadMessagesCount = ContactMessage::where('is_read', false)->count();

        return view('admin.notes.index', compact('notes', 'categories', 'unreadMessagesCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'summary' => 'required|string',
            'content' => 'required|string',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['is_published'] = $request->has('is_published');
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        Note::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Catatan (Note) berhasil ditambahkan!',
                'redirect' => route('admin.notes.index'),
            ]);
        }

        return redirect()->route('admin.notes.index')->with('success', 'Catatan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $note = Note::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'summary' => 'required|string',
            'content' => 'required|string',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_published'] = $request->has('is_published');
        if ($validated['is_published'] && !$note->published_at) {
            $validated['published_at'] = now();
        }

        $note->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Catatan (Note) berhasil diperbarui!',
                'redirect' => route('admin.notes.index'),
            ]);
        }

        return redirect()->route('admin.notes.index')->with('success', 'Catatan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Catatan berhasil dihapus!',
        ]);
    }
}
