<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TuitionPost;
use App\Models\Subject;
use App\Models\Application;

class TuitionPostController extends Controller
{
    public function index(Request $request)
    {
        $query = TuitionPost::with('user', 'subject', 'applications')
            ->where('is_approved', true)
            ->where('status', 'open');

        // Filter by subject
        if ($request->has('subject') && $request->subject) {
            $query->where('subject_id', $request->subject);
        }

        // Filter by class level
        if ($request->has('class_level') && $request->class_level) {
            $query->where('class_level', 'like', '%' . $request->class_level . '%');
        }

        // Filter by location
        if ($request->has('location') && $request->location) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by teaching mode
        if ($request->has('teaching_mode') && $request->teaching_mode) {
            $query->where('teaching_mode', $request->teaching_mode);
        }

        // Filter by budget
        if ($request->has('budget_min') && $request->budget_min) {
            $query->where('budget_max', '>=', $request->budget_min);
        }
        if ($request->has('budget_max') && $request->budget_max) {
            $query->where('budget_min', '<=', $request->budget_max);
        }

        $tuitionPosts = $query->latest()->paginate(12);
        $subjects = Subject::where('is_active', true)->get();

        return view('tuition-posts.index', compact('tuitionPosts', 'subjects'));
    }

    public function show(TuitionPost $tuitionPost)
    {
        $tuitionPost->load('user', 'subject', 'applications.tutor.user');
        
        return view('tuition-posts.show', compact('tuitionPost'));
    }

    public function create()
    {
        $subjects = Subject::where('is_active', true)->get();
        
        return view('tuition-posts.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'description' => 'required|string|max:1000',
            'class_level' => 'required|string|max:100',
            'teaching_mode' => 'required|in:online,offline,both',
            'budget_min' => 'required|numeric|min:0',
            'budget_max' => 'required|numeric|min:0|gte:budget_min',
            'location' => 'required|string|max:255',
            'availability' => 'required|array|min:1',
            'availability.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
        ]);

        $tuitionPost = TuitionPost::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'subject_id' => $request->subject_id,
            'description' => $request->description,
            'class_level' => $request->class_level,
            'teaching_mode' => $request->teaching_mode,
            'budget_min' => $request->budget_min,
            'budget_max' => $request->budget_max,
            'location' => $request->location,
            'availability' => $request->availability,
            'status' => 'open',
            'is_approved' => true, // Auto-approve for now
        ]);

        return redirect()->route('tuition-posts.show', $tuitionPost)
            ->with('success', 'Tuition post created successfully!');
    }

    public function myPosts()
    {
        $tuitionPosts = TuitionPost::where('user_id', auth()->id())
            ->with('subject', 'applications')
            ->latest()
            ->paginate(10);
        
        return view('tuition-posts.my-posts', compact('tuitionPosts'));
    }

    public function close(TuitionPost $tuitionPost)
    {
        // Check if the user owns this tuition post
        if ($tuitionPost->user_id !== auth()->id()) {
            abort(403, 'You can only close your own tuition posts.');
        }

        $tuitionPost->update(['status' => 'closed']);

        return back()->with('success', 'Tuition post closed successfully!');
    }

    public function apply(Request $request)
    {
        // Handle application status changes (accept/reject)
        if ($request->has('application_id') && $request->has('action')) {
            $application = Application::findOrFail($request->application_id);
            
            if ($request->action === 'accept') {
                $application->update(['status' => 'accepted', 'responded_at' => now()]);
                return back()->with('success', 'Application accepted successfully!');
            } elseif ($request->action === 'reject') {
                $application->update(['status' => 'rejected', 'responded_at' => now()]);
                return back()->with('success', 'Application rejected successfully!');
            }
        }

        // Handle new application submission
        $request->validate([
            'tuition_post_id' => 'required|exists:tuition_posts,id',
            'message' => 'required|string|max:500',
            'proposed_rate' => 'required|numeric|min:0',
        ]);

        $tuitionPost = TuitionPost::findOrFail($request->tuition_post_id);

        // Check if tutor has already applied
        $existingApplication = Application::where('tuition_post_id', $tuitionPost->id)
            ->where('tutor_id', auth()->user()->tutor->id)
            ->first();

        if ($existingApplication) {
            return back()->with('error', 'You have already applied to this tuition post.');
        }

        Application::create([
            'tuition_post_id' => $tuitionPost->id,
            'tutor_id' => auth()->user()->tutor->id,
            'message' => $request->message,
            'proposed_rate' => $request->proposed_rate,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Application submitted successfully!');
    }
}
