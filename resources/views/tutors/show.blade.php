@extends('layouts.app')

@section('title', $tutor->user->name . ' - TutionLink')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Tutor Profile Header -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="p-6">
                <div class="flex items-start space-x-6">
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 bg-primary rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-3xl"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $tutor->user->name }}</h1>
                        <p class="text-gray-600 mt-1">{{ $tutor->qualification }}</p>
                        <div class="flex items-center mt-2">
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $tutor->average_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                                <span class="ml-2 text-sm text-gray-600">({{ $tutor->total_reviews }} reviews)</span>
                            </div>
                            <span class="ml-4 text-sm text-gray-500">{{ $tutor->experience_years }} years experience</span>
                        </div>
                        <div class="mt-4 flex items-center space-x-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ $tutor->location }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-dollar-sign mr-1"></i>
                                ${{ $tutor->hourly_rate }}/hour
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                <i class="fas fa-video mr-1"></i>
                                {{ ucfirst($tutor->teaching_mode) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- About -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">About</h2>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 leading-relaxed">{{ $tutor->bio }}</p>
                    </div>
                </div>

                <!-- Subjects -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">Subjects</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($tutor->subjects as $subject)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h3 class="font-semibold text-gray-900">{{ $subject->name }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $subject->pivot->experience_description }}</p>
                                <p class="text-sm font-medium text-primary mt-2">${{ $subject->pivot->hourly_rate }}/hour</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Reviews -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">Reviews</h2>
                    </div>
                    <div class="p-6">
                        @if($tutor->reviews->count() > 0)
                            <div class="space-y-4">
                                @foreach($tutor->reviews as $review)
                                <div class="border-b border-gray-200 pb-4 last:border-b-0">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="flex">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="ml-2 text-sm text-gray-600">{{ $review->student->name }}</span>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-gray-700 mt-2">{{ $review->comment }}</p>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No reviews yet</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Contact Info -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">Contact</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-700">{{ $tutor->user->email }}</span>
                            </div>
                            @if($tutor->user->phone)
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-700">{{ $tutor->user->phone }}</span>
                            </div>
                            @endif
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-700">{{ $tutor->location }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Availability -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">Availability</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-2">
                            @php
                                $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            @endphp
                            @foreach($days as $day)
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full {{ in_array($day, $tutor->availability) ? 'bg-green-500' : 'bg-gray-300' }} mr-2"></span>
                                <span class="text-sm text-gray-700 capitalize">{{ $day }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                @auth
                    @if(auth()->user()->isStudent())
                        <div class="bg-white rounded-lg shadow-md">
                            <div class="p-6">
                                <a href="{{ route('tuition-posts.create') }}" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-red-700 transition-colors flex items-center justify-center">
                                    <i class="fas fa-plus mr-2"></i>
                                    Post Tuition Request
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="p-6">
                            <a href="{{ route('register', ['role' => 'student']) }}" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-red-700 transition-colors flex items-center justify-center">
                                <i class="fas fa-user-plus mr-2"></i>
                                Register to Contact
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
