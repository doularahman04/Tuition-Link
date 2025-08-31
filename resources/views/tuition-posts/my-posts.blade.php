@extends('layouts.app')

@section('title', 'My Tuition Posts - TutionLink')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Tuition Posts</h1>
                <p class="text-gray-600 mt-1">Manage your tuition requirements</p>
            </div>
            <a href="{{ route('tuition-posts.create') }}" 
               class="bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Create New Post
            </a>
        </div>

        @if($tuitionPosts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($tuitionPosts as $post)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $post->title }}</h3>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $post->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </div>
                        
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $post->description }}</p>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-book w-4 mr-2"></i>
                                <span>{{ $post->subject->name }}</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-graduation-cap w-4 mr-2"></i>
                                <span>{{ $post->class_level }}</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-dollar-sign w-4 mr-2"></i>
                                <span>${{ $post->budget_min }} - ${{ $post->budget_max }}/hour</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                                <span>{{ $post->location }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                            <span>{{ $post->applications->count() }} applications</span>
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('tuition-posts.show', $post) }}" 
                               class="flex-1 bg-blue-500 text-white text-center py-2 px-3 rounded text-sm hover:bg-blue-600 transition-colors">
                                View Details
                            </a>
                            @if($post->status === 'open')
                            <form method="POST" action="{{ route('tuition-posts.store') }}" class="inline">
                                @csrf
                                <input type="hidden" name="post_id" value="{{ $post->id }}">
                                <input type="hidden" name="action" value="close">
                                <button type="submit" 
                                        class="bg-gray-500 text-white py-2 px-3 rounded text-sm hover:bg-gray-600 transition-colors"
                                        onclick="return confirm('Are you sure you want to close this post?')">
                                    Close
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $tuitionPosts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-file-alt text-6xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No tuition posts yet</h3>
                <p class="text-gray-600 mb-6">Create your first tuition post to find the perfect tutor.</p>
                <a href="{{ route('tuition-posts.create') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-red-700">
                    <i class="fas fa-plus mr-2"></i>
                    Create Your First Post
                </a>
            </div>
        @endif
    </div>
</div>

<style>
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
