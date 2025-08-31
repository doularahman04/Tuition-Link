@extends('layouts.app')

@section('title', 'Tutor Dashboard - TutionLink')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Welcome back, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600 mt-2">Manage your applications and find new opportunities.</p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center">
                    <i class="fas fa-search text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Find Jobs</h3>
                    <p class="text-gray-600">Browse tuition opportunities</p>
                </div>
            </div>
            <a href="{{ route('tuition-posts.index') }}" class="mt-4 inline-block bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                Browse Jobs
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-edit text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Update Profile</h3>
                    <p class="text-gray-600">Edit your tutor profile</p>
                </div>
            </div>
            <a href="{{ route('tutor.profile') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition-colors">
                Edit Profile
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-envelope text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Messages</h3>
                    <p class="text-gray-600">Chat with students</p>
                </div>
            </div>
            <a href="{{ route('messages.index') }}" class="mt-4 inline-block bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition-colors">
                View Messages
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- My Applications -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">My Applications</h2>
            </div>
            <div class="p-6">
                @if($applications->count() > 0)
                    <div class="space-y-4">
                        @foreach($applications as $application)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $application->tuitionPost->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $application->tuitionPost->subject->name }} - {{ $application->tuitionPost->class_level }}</p>
                                    <p class="text-sm text-gray-500">Posted by {{ $application->tuitionPost->user->name }}</p>
                                    @if($application->proposed_rate)
                                        <p class="text-sm text-green-600">${{ $application->proposed_rate }}/hour</p>
                                    @endif
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full 
                                    @if($application->status === 'accepted') bg-green-100 text-green-800
                                    @elseif($application->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('tutor.applications') }}" class="text-primary hover:text-red-700 font-medium">
                            View All Applications →
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No applications yet.</p>
                        <a href="{{ route('tuition-posts.index') }}" class="mt-2 inline-block text-primary hover:text-red-700 font-medium">
                            Find tuition opportunities
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Tuition Posts -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Recent Tuition Posts</h2>
            </div>
            <div class="p-6">
                @if($recentPosts->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentPosts as $post)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $post->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $post->subject->name }} - {{ $post->class_level }}</p>
                                    <p class="text-sm text-gray-500">Posted by {{ $post->user->name }}</p>
                                    @if($post->budget_min && $post->budget_max)
                                        <p class="text-sm text-green-600">${{ $post->budget_min }} - ${{ $post->budget_max }}/hour</p>
                                    @endif
                                </div>
                                <a href="{{ route('tuition-posts.show', $post) }}" class="text-primary hover:text-red-700 font-medium">
                                    View Details
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('tuition-posts.index') }}" class="text-primary hover:text-red-700 font-medium">
                            View All Posts →
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No tuition posts available at the moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
