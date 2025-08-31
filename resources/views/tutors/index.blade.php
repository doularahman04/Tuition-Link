@extends('layouts.app')

@section('title', 'Find Tutors - TutionLink')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Find Your Perfect Tutor</h1>
        <p class="text-gray-600 mt-2">Browse qualified tutors in your area</p>
    </div>

    <!-- Search and Filter Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('tutors.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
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
                <label for="min_rating" class="block text-sm font-medium text-gray-700 mb-1">Min Rating</label>
                <select name="min_rating" id="min_rating" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary">
                    <option value="">Any Rating</option>
                    <option value="4" {{ request('min_rating') == '4' ? 'selected' : '' }}>4+ Stars</option>
                    <option value="3" {{ request('min_rating') == '3' ? 'selected' : '' }}>3+ Stars</option>
                    <option value="2" {{ request('min_rating') == '2' ? 'selected' : '' }}>2+ Stars</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
            </div>
        </form>
    </div>

    <!-- Results -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($tutors as $tutor)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
            <div class="p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-16 h-16 bg-gray-300 rounded-full flex items-center justify-center">
                        @if($tutor->profile_picture)
                            <img src="{{ $tutor->profile_picture }}" alt="{{ $tutor->user->name }}" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <i class="fas fa-user text-gray-500 text-xl"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $tutor->user->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $tutor->qualification }}</p>
                        <div class="flex items-center mt-1">
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $tutor->average_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                            <span class="text-sm text-gray-500 ml-2">({{ $tutor->total_reviews }})</span>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-gray-600 text-sm mb-2">{{ Str::limit($tutor->bio, 100) }}</p>
                    <div class="flex flex-wrap gap-1">
                        @foreach($tutor->subjects->take(3) as $subject)
                            <span class="px-2 py-1 bg-primary text-white text-xs rounded">{{ $subject->name }}</span>
                        @endforeach
                        @if($tutor->subjects->count() > 3)
                            <span class="px-2 py-1 bg-gray-200 text-gray-600 text-xs rounded">+{{ $tutor->subjects->count() - 3 }} more</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                    <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $tutor->location ?: 'Location not specified' }}</span>
                    <span><i class="fas fa-clock mr-1"></i>{{ $tutor->experience_years }} years exp.</span>
                </div>

                @if($tutor->hourly_rate)
                <div class="mb-4">
                    <span class="text-lg font-semibold text-green-600">${{ $tutor->hourly_rate }}/hour</span>
                </div>
                @endif

                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">
                        <i class="fas fa-chalkboard-teacher mr-1"></i>{{ ucfirst($tutor->teaching_mode) }}
                    </span>
                    <a href="{{ route('tutors.show', $tutor) }}" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors text-sm">
                        View Profile
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No tutors found</h3>
            <p class="text-gray-600">Try adjusting your search criteria or check back later.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($tutors->hasPages())
    <div class="mt-8">
        {{ $tutors->links() }}
    </div>
    @endif
</div>
@endsection
