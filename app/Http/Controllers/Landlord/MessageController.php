<?php

// app/Http/Controllers/Landlord/MessageController.php
namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function student(User $student)
    {
        $messages = Message::where(function ($q) use ($student) {
                $q->where('sender_id', Auth::id())
                  ->orWhere('receiver_id', Auth::id());
            })
            ->where(function ($q) use ($student) {
                $q->where('sender_id', $student->id)
                  ->orWhere('receiver_id', $student->id);
            })
            ->orderBy('created_at')
            ->get();

        return view('landlord.chat', compact('messages', 'student'));
    }

    public function send(Request $request, User $student)
    {
        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $student->id,
            'message' => $request->message
        ]);

        return back();
    }
}
