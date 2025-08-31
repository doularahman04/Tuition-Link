@extends('layouts.app')

@section('title', 'TutionLink - Find Your Perfect Tutor')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-50 to-gray-100 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-gray-800 mb-6">
            Find Your Perfect <span class="text-primary">Tutor</span>
        </h1>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
            Connect with qualified tutors in your area. Whether you're a student looking for help or a tutor wanting to share your knowledge, TutionLink makes it easy to find the perfect match.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('tutors.index') }}" class="inline-block border-2 border-primary text-primary px-8 py-3 rounded-md font-semibold hover:bg-primary hover:text-white transition-colors">
                Find a Tutor
            </a>
            <a href="{{ route('register') }}?role=tutor" class="inline-block bg-primary text-white px-8 py-3 rounded-md font-semibold hover:bg-red-700 transition-colors">
                Become a Tutor
            </a>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">How It Works</h2>
            <p class="text-lg text-gray-600">Getting started is simple and straightforward</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-primary rounded-lg flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-xl">1</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Sign Up</h3>
                <p class="text-gray-600">Create your account as a student or tutor</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-primary rounded-lg flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-xl">2</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Browse & Connect</h3>
                <p class="text-gray-600">Find tutors or students in your area</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-primary rounded-lg flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-xl">3</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Book Sessions</h3>
                <p class="text-gray-600">Schedule lessons that work for both parties</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-primary rounded-lg flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-xl">4</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Learn & Grow</h3>
                <p class="text-gray-600">Achieve your learning goals together</p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="bg-primary py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-white mb-2">500+</div>
                <div class="text-white text-lg">Active Tutors</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-white mb-2">1000+</div>
                <div class="text-white text-lg">Happy Students</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-white mb-2">50+</div>
                <div class="text-white text-lg">Subjects</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-white mb-2">4.8★</div>
                <div class="text-white text-lg">Average Rating</div>
            </div>
        </div>
    </div>
</section>

<!-- Ready to Start Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Ready to Start Learning?</h2>
        <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
            Join thousands of students and tutors who are already using TutionLink to achieve their educational goals.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="inline-block bg-primary text-white px-8 py-3 rounded-md font-semibold hover:bg-red-700 transition-colors">
                Get Started Today
            </a>
            <a href="{{ route('login') }}" class="inline-block border-2 border-primary text-primary px-8 py-3 rounded-md font-semibold hover:bg-primary hover:text-white transition-colors">
                Sign In
            </a>
        </div>
    </div>
</section>

<!-- Featured Subjects Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Popular Subjects</h2>
            <p class="text-lg text-gray-600">Find tutors for your favorite subjects</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @php
                $popularSubjects = ['Mathematics', 'English', 'Physics', 'Chemistry', 'Biology', 'Programming'];
            @endphp
            
            @foreach($popularSubjects as $subject)
            <div class="bg-white rounded-lg p-6 text-center shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-book text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-800">{{ $subject }}</h3>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-8">
            <a href="{{ route('subjects.index') }}" class="inline-block text-primary hover:text-red-700 font-semibold">
                View All Subjects →
            </a>
        </div>
    </div>
</section>
@endsection
