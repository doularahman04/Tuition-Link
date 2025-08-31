@extends('layouts.app')

@section('title', 'Student Dashboard - TutionLink')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Welcome back, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600 mt-2">Manage your tuition posts and find the perfect tutor.</p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center">
                    <i class="fas fa-plus text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Post Tuition Need</h3>
                    <p class="text-gray-600">Create a new tuition requirement</p>
                </div>
            </div>
            <a href="{{ route('tuition-posts.create') }}" class="mt-4 inline-block bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                Post Now
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-search text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Find Tutors</h3>
                    <p class="text-gray-600">Browse qualified tutors</p>
                </div>
            </div>
            <a href="{{ route('tutors.index') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition-colors">
                Browse Tutors
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-envelope text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Messages</h3>
                    <p class="text-gray-600">Chat with tutors</p>
                </div>
            </div>
            <a href="{{ route('messages.index') }}" class="mt-4 inline-block bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition-colors">
                View Messages
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- My Tuition Posts -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">My Tuition Posts</h2>
            </div>
            <div class="p-6">
                @if($myPosts->count() > 0)
                    <div class="space-y-4">
                        @foreach($myPosts as $post)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $post->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $post->subject->name }} - {{ $post->class_level }}</p>
                                    <p class="text-sm text-gray-500">{{ $post->applications->count() }} applications</p>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full 
                                    @if($post->status === 'active') bg-green-100 text-green-800
                                    @elseif($post->status === 'completed') bg-gray-100 text-gray-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($post->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('tuition-posts.my-posts') }}" class="text-primary hover:text-red-700 font-medium">
                            View All Posts →
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No tuition posts yet.</p>
                        <a href="{{ route('tuition-posts.create') }}" class="mt-2 inline-block text-primary hover:text-red-700 font-medium">
                            Create your first post
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Tutors -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Featured Tutors</h2>
            </div>
            <div class="p-6">
                @if($recentTutors->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentTutors as $tutor)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center">
                                    @if($tutor->profile_picture)
                                        <img src="{{ $tutor->profile_picture }}" alt="{{ $tutor->user->name }}" class="w-12 h-12 rounded-full object-cover">
                                    @else
                                        <i class="fas fa-user text-gray-500"></i>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $tutor->user->name }}</h3>
                                    <p class="text-sm text-gray-600">
                                        @foreach($tutor->subjects->take(2) as $subject)
                                            {{ $subject->name }}@if(!$loop->last), @endif
                                        @endforeach
                                    </p>
                                    <div class="flex items-center mt-1">
                                        <div class="flex text-yellow-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $tutor->average_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="text-sm text-gray-500 ml-2">({{ $tutor->total_reviews }})</span>
                                    </div>
                                </div>
                                <a href="{{ route('tutors.show', $tutor) }}" class="text-primary hover:text-red-700 font-medium">
                                    View Profile
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('tutors.index') }}" class="text-primary hover:text-red-700 font-medium">
                            View All Tutors →
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No tutors available at the moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
