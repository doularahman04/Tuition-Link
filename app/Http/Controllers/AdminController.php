<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TuitionPost;
use App\Models\Tutor;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::with('tutor')
            ->latest()
            ->paginate(20);
        
        return view('admin.users', compact('users'));
    }

    public function tuitionPosts()
    {
        $tuitionPosts = TuitionPost::with('user', 'subject')
            ->withCount('applications')
            ->latest()
            ->paginate(20);
        
        return view('admin.tuition-posts', compact('tuitionPosts'));
    }

    public function approveTuitionPost(TuitionPost $tuitionPost)
    {
        $tuitionPost->update(['is_approved' => true]);
        
        return back()->with('success', 'Tuition post approved successfully!');
    }

    public function deleteTuitionPost(TuitionPost $tuitionPost)
    {
        $tuitionPost->delete();
        
        return back()->with('success', 'Tuition post deleted successfully!');
    }

    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        
        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "User {$status} successfully!");
    }
}
