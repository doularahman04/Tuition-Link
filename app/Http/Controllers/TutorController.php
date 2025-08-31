<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tutor;
use App\Models\Subject;
use App\Models\Application;
use App\Models\TuitionPost;

class TutorController extends Controller
{
    public function index(Request $request)
    {
        $query = Tutor::with('user', 'subjects', 'reviews')
            ->where('is_active', true);

        // Filter by subject
        if ($request->has('subject') && $request->subject) {
            $query->whereHas('subjects', function($q) use ($request) {
                $q->where('subjects.id', $request->subject);
            });
        }

        // Filter by location
        if ($request->has('location') && $request->location) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by teaching mode
        if ($request->has('teaching_mode') && $request->teaching_mode) {
            $query->where('teaching_mode', $request->teaching_mode);
        }

        // Filter by rating
        if ($request->has('min_rating') && $request->min_rating) {
            $query->whereHas('reviews', function($q) use ($request) {
                $q->havingRaw('AVG(rating) >= ?', [$request->min_rating]);
            });
        }

        $tutors = $query->paginate(12);
        $subjects = Subject::where('is_active', true)->get();

        return view('tutors.index', compact('tutors', 'subjects'));
    }

    public function show(Tutor $tutor)
    {
        $tutor->load('user', 'subjects', 'reviews.student');
        $reviews = $tutor->reviews()->with('student')->latest()->paginate(5);
        
        return view('tutors.show', compact('tutor', 'reviews'));
    }

    public function profile()
    {
        $tutor = auth()->user()->tutor;
        $subjects = Subject::where('is_active', true)->get();
        
        return view('tutors.profile', compact('tutor', 'subjects'));
    }

    public function updateProfile(Request $request)
    {
        $tutor = auth()->user()->tutor;
        
        $request->validate([
            'bio' => 'nullable|string|max:1000',
            'qualification' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0|max:50',
            'hourly_rate' => 'nullable|numeric|min:0',
            'teaching_mode' => 'required|in:online,offline,both',
            'location' => 'nullable|string|max:255',
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'exists:subjects,id',
        ]);
        
        $tutor->update($request->except('subjects'));
        
        // Sync subjects
        $tutor->subjects()->sync($request->subjects);
        
        return back()->with('success', 'Profile updated successfully!');
    }

    public function applications()
    {
        $tutor = auth()->user()->tutor;
        $applications = Application::where('tutor_id', $tutor->id)
            ->with('tuitionPost.user', 'tuitionPost.subject')
            ->latest()
            ->paginate(10);
        
        return view('tutors.applications', compact('applications'));
    }

    public function subjects()
    {
        $subjects = Subject::where('is_active', true)
            ->withCount('tutors')
            ->get()
            ->groupBy('category');
        
        return view('subjects.index', compact('subjects'));
    }
}
