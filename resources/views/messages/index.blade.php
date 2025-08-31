@extends('layouts.app')

@section('title', 'Messages - TutionLink')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">Messages</h1>
                <p class="text-gray-600 mt-1">Manage your conversations with tutors and students</p>
            </div>
            
            <div class="p-6">
                @if(auth()->user()->isStudent())
                    <div class="text-center py-8">
                        <div class="text-gray-400 mb-4">
                            <i class="fas fa-comments text-6xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No messages yet</h3>
                        <p class="text-gray-600 mb-4">Start a conversation with a tutor by applying to their tuition posts.</p>
                        <a href="{{ route('tutors.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-red-700">
                            <i class="fas fa-search mr-2"></i>
                            Find Tutors
                        </a>
                    </div>
                @elseif(auth()->user()->isTutor())
                    <div class="text-center py-8">
                        <div class="text-gray-400 mb-4">
                            <i class="fas fa-comments text-6xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No messages yet</h3>
                        <p class="text-gray-600 mb-4">Students will contact you when they apply to your tuition posts.</p>
                        <a href="{{ route('tuition-posts.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-red-700">
                            <i class="fas fa-search mr-2"></i>
                            Browse Tuition Posts
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="text-gray-400 mb-4">
                            <i class="fas fa-comments text-6xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No messages yet</h3>
                        <p class="text-gray-600">Messages will appear here when users start conversations.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
