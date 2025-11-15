<?php

// app/Http/Controllers/Student/MessageController.php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function landlord(User $landlord)
    {
        $messages = Message::where(function ($q) use ($landlord) {
                $q->where('sender_id', Auth::id())
                  ->orWhere('receiver_id', Auth::id());
            })
            ->where(function ($q) use ($landlord) {
                $q->where('sender_id', $landlord->id)
                  ->orWhere('receiver_id', $landlord->id);
            })
            ->orderBy('created_at')
            ->get();

        return view('student.chat', compact('messages', 'landlord'));
    }

    public function send(Request $request, User $landlord)
    {
        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $landlord->id,
            'message' => $request->message
        ]);

        return back();
    }
}
