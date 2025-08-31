<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TuitionPost;
use App\Models\Application;
use App\Models\Tutor;
use App\Models\User;
use App\Models\Message;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function student()
    {
        $user = auth()->user();
        $myPosts = TuitionPost::where('user_id', $user->id)->latest()->take(5)->get();
        $recentTutors = Tutor::with('user', 'subjects')
            ->where('is_active', true)
            ->where('is_verified', true)
            ->latest()
            ->take(4)
            ->get();
        
        return view('dashboard.student', compact('myPosts', 'recentTutors'));
    }

    public function tutor()
    {
        $user = auth()->user();
        $tutor = $user->tutor;
        $applications = Application::where('tutor_id', $tutor->id)
            ->with('tuitionPost.user', 'tuitionPost.subject')
            ->latest()
            ->take(5)
            ->get();
        
        $recentPosts = TuitionPost::with('user', 'subject')
            ->where('is_approved', true)
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();
        
        return view('dashboard.tutor', compact('applications', 'recentPosts'));
    }

    public function admin()
    {
        $totalUsers = User::count();
        $totalTutors = Tutor::count();
        $totalPosts = TuitionPost::count();
        $pendingPosts = TuitionPost::where('is_approved', false)->count();
        
        $recentUsers = User::latest()->take(5)->get();
        $recentPosts = TuitionPost::with('user', 'subject')
            ->latest()
            ->take(5)
            ->get();
        
        return view('dashboard.admin', compact(
            'totalUsers', 
            'totalTutors', 
            'totalPosts', 
            'pendingPosts',
            'recentUsers',
            'recentPosts'
        ));
    }

    public function editProfile()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);
        
        $user->update($request->only(['name', 'phone', 'address']));
        
        return back()->with('success', 'Profile updated successfully!');
    }

    public function messages()
    {
        $user = auth()->user();
        $messages = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with('sender', 'receiver')
            ->latest()
            ->get()
            ->groupBy(function($message) use ($user) {
                return $message->sender_id == $user->id ? $message->receiver_id : $message->sender_id;
            });
        
        return view('messages.index', compact('messages'));
    }
}
