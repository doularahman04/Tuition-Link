<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Tutor;
use App\Models\TuitionPost;

class HomeController extends Controller
{
    public function index()
    {
        $subjects = Subject::where('is_active', true)->take(6)->get();
        $featuredTutors = Tutor::with('user', 'subjects')
            ->where('is_active', true)
            ->where('is_verified', true)
            ->take(6)
            ->get();
        
        $recentPosts = TuitionPost::with('user', 'subject')
            ->where('is_approved', true)
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();
        
        return view('home', compact('subjects', 'featuredTutors', 'recentPosts'));
    }
}
