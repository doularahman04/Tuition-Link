@extends('layouts.app')

@section('title', 'Find Tuition Jobs - TutionLink')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Find Tuition Opportunities</h1>
            <p class="text-gray-600 mt-2">Browse tuition requirements posted by students</p>
        </div>
        @auth
            @if(auth()->user()->isStudent())
                <a href="{{ route('tuition-posts.create') }}" class="bg-primary text-white px-6 py-3 rounded-md hover:bg-red-700 transition-colors flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Post Tuition Need
                </a>
            @endif
        @endauth
    </div>

    <!-- Search and Filter Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('tuition-posts.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <div>
                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                <select name="subject" id="subject" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="class_level" class="block text-sm font-medium text-gray-700 mb-1">Class Level</label>
                <input type="text" name="class_level" id="class_level" value="{{ request('class_level') }}" 
                       placeholder="e.g., Class 10, University" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input type="text" name="location" id="location" value="{{ request('location') }}" 
                       placeholder="Enter location" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <div>
                <label for="teaching_mode" class="block text-sm font-medium text-gray-700 mb-1">Teaching Mode</label>
                <select name="teaching_mode" id="teaching_mode" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary">
                    <option value="">All Modes</option>
                    <option value="online" {{ request('teaching_mode') == 'online' ? 'selected' : '' }}>Online</option>
                    <option value="offline" {{ request('teaching_mode') == 'offline' ? 'selected' : '' }}>Offline</option>
                    <option value="both" {{ request('teaching_mode') == 'both' ? 'selected' : '' }}>Both</option>
                </select>
            </div>

            <div>
                <label for="budget_min" class="block text-sm font-medium text-gray-700 mb-1">Min Budget</label>
                <input type="number" name="budget_min" id="budget_min" value="{{ request('budget_min') }}" 
                       placeholder="Min $/hour" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
            </div>
        </form>
    </div>

    <!-- Results -->
    <div class="space-y-6">
        @forelse($tuitionPosts as $post)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $post->title }}</h3>
                        <div class="flex items-center space-x-4 text-sm text-gray-600 mb-2">
                            <span><i class="fas fa-book mr-1"></i>{{ $post->subject->name }}</span>
                            <span><i class="fas fa-graduation-cap mr-1"></i>{{ $post->class_level }}</span>
                            <span><i class="fas fa-user mr-1"></i>{{ $post->user->name }}</span>
                        </div>
                        <p class="text-gray-600 mb-3">{{ Str::limit($post->description, 200) }}</p>
                    </div>
                    <div class="text-right">
                        @if($post->budget_min && $post->budget_max)
                            <div class="text-lg font-semibold text-green-600">${{ $post->budget_min }} - ${{ $post->budget_max }}/hour</div>
                        @elseif($post->budget_min)
                            <div class="text-lg font-semibold text-green-600">${{ $post->budget_min }}+/hour</div>
                        @else
                            <div class="text-sm text-gray-500">Budget not specified</div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                    <div class="flex items-center space-x-4">
                        @if($post->location)
                            <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $post->location }}</span>
                        @endif
                        <span><i class="fas fa-chalkboard-teacher mr-1"></i>{{ ucfirst($post->teaching_mode) }}</span>
                        <span><i class="fas fa-clock mr-1"></i>{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                            {{ $post->applications->count() }} applications
                        </span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        @if(auth()->check() && auth()->user()->isTutor())
                            <a href="{{ route('tuition-posts.show', $post) }}" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                                Apply Now
                            </a>
                        @endif
                        <a href="{{ route('tuition-posts.show', $post) }}" class="border border-primary text-primary px-4 py-2 rounded-md hover:bg-primary hover:text-white transition-colors">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No tuition posts found</h3>
            <p class="text-gray-600">Try adjusting your search criteria or check back later.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($tuitionPosts->hasPages())
    <div class="mt-8">
        {{ $tuitionPosts->links() }}
    </div>
    @endif
</div>
@endsection
