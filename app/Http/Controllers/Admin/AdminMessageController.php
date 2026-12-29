<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->get();
        $unreadMessagesCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadMessagesCount'));
    }

    public function show($id)
    {
        $message = ContactMessage::findOrFail($id);
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        $unreadCount = ContactMessage::where('is_read', false)->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $message->id,
                'name' => $message->name,
                'email' => $message->email,
                'subject' => $message->subject ?? 'Pesan Kontak',
                'message' => $message->message,
                'created_at' => $message->created_at->format('d M Y H:i'),
                'is_read' => true,
            ],
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markAsRead($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);

        $unreadCount = ContactMessage::where('is_read', false)->count();

        return response()->json([
            'status' => 'success',
            'message' => 'Pesan ditandai sudah dibaca.',
            'unreadCount' => $unreadCount,
        ]);
    }

    public function destroy($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        $unreadCount = ContactMessage::where('is_read', false)->count();

        return response()->json([
            'status' => 'success',
            'message' => 'Pesan berhasil dihapus!',
            'unreadCount' => $unreadCount,
        ]);
    }
}
