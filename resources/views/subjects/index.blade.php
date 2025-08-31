@extends('layouts.app')

@section('title', 'Browse Subjects - TutionLink')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Browse Subjects</h1>
        <p class="text-gray-600 mt-2">Find tutors for your favorite subjects</p>
    </div>

    @foreach($subjects as $category => $categorySubjects)
    <div class="mb-12">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">{{ $category }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($categorySubjects as $subject)
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center">
                            <i class="fas fa-book text-white"></i>
                        </div>
                        <span class="text-sm text-gray-500">{{ $subject->tutors_count }} tutors</span>
                    </div>
                    
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $subject->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($subject->description, 80) }}</p>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('tutors.index', ['subject' => $subject->id]) }}" class="flex-1 bg-primary text-white text-center px-4 py-2 rounded-md hover:bg-red-700 transition-colors text-sm">
                            Find Tutors
                        </a>
                        <a href="{{ route('tuition-posts.index', ['subject' => $subject->id]) }}" class="flex-1 border border-primary text-primary text-center px-4 py-2 rounded-md hover:bg-primary hover:text-white transition-colors text-sm">
                            Find Jobs
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
@endsection
