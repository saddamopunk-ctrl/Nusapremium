<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ContactMessage;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = ContactMessage::latest()->paginate(10);
        return view('admin.feedbacks.index', compact('feedbacks'));
    }

    public function show(ContactMessage $feedback)
    {
        $feedback->update(['is_read' => true]);
        return view('admin.feedbacks.show', compact('feedback'));
    }

    public function markAsRead(ContactMessage $feedback)
    {
        $feedback->update(['is_read' => true]);
        return back()->with('success', 'Pesan ditandai sebagai sudah dibaca.');
    }

    public function destroy(ContactMessage $feedback)
    {
        $feedback->delete();
        return redirect()->route('admin.feedbacks.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
