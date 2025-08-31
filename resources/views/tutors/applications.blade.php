@extends('layouts.app')

@section('title', 'My Applications - Tutor Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Applications</h1>
        <p class="text-gray-600 mt-2">Track all your tuition post applications.</p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-file-alt text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $applications->total() }}</h3>
                    <p class="text-gray-600">Total Applications</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $applications->where('status', 'pending')->count() }}</h3>
                    <p class="text-gray-600">Pending</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $applications->where('status', 'accepted')->count() }}</h3>
                    <p class="text-gray-600">Accepted</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-times-circle text-white"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $applications->where('status', 'rejected')->count() }}</h3>
                    <p class="text-gray-600">Rejected</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Applications List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">All Applications</h2>
        </div>
        
        <div class="divide-y divide-gray-200">
            @if($applications->count() > 0)
                @foreach($applications as $application)
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $application->tuitionPost->title }}</h3>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($application->status === 'accepted') bg-green-100 text-green-800
                                    @elseif($application->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                                <div>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-book mr-2"></i>
                                        {{ $application->tuitionPost->subject->name }} - {{ $application->tuitionPost->class_level }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-user mr-2"></i>
                                        Posted by {{ $application->tuitionPost->user->name }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-map-marker-alt mr-2"></i>
                                        {{ $application->tuitionPost->location }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-dollar-sign mr-2"></i>
                                        Budget: ${{ $application->tuitionPost->budget_min }} - ${{ $application->tuitionPost->budget_max }}/hour
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-video mr-2"></i>
                                        {{ ucfirst($application->tuitionPost->teaching_mode) }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-calendar mr-2"></i>
                                        Applied {{ $application->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            
                            @if($application->proposed_rate)
                            <div class="mb-3">
                                <p class="text-sm font-medium text-green-600">
                                    <i class="fas fa-dollar-sign mr-1"></i>
                                    Your proposed rate: ${{ $application->proposed_rate }}/hour
                                </p>
                            </div>
                            @endif
                            
                            @if($application->message)
                            <div class="mb-3">
                                <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">
                                    <strong>Your message:</strong><br>
                                    {{ $application->message }}
                                </p>
                            </div>
                            @endif
                            
                            @if($application->responded_at)
                            <div class="text-xs text-gray-500">
                                Response received: {{ $application->responded_at->diffForHumans() }}
                            </div>
                            @endif
                        </div>
                        
                        <div class="ml-4 flex flex-col space-y-2">
                            <a href="{{ route('tuition-posts.show', $application->tuitionPost) }}" 
                                class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                View Post
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="p-6 text-center">
                    <div class="text-gray-400 mb-4">
                        <i class="fas fa-file-alt text-6xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No applications yet</h3>
                    <p class="text-gray-600 mb-4">Start applying to tuition posts to see your applications here.</p>
                    <a href="{{ route('tuition-posts.index') }}" 
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-red-700">
                        <i class="fas fa-search mr-2"></i>
                        Browse Tuition Posts
                    </a>
                </div>
            @endif
        </div>
        
        @if($applications->count() > 0)
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $applications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
