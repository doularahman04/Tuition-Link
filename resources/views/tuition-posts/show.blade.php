@extends('layouts.app')

@section('title', $tuitionPost->title . ' - TutionLink')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Tuition Post Header -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $tuitionPost->title }}</h1>
                        <p class="text-gray-600 mt-2">Posted by {{ $tuitionPost->user->name }}</p>
                        <div class="mt-4 flex items-center space-x-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-book mr-1"></i>
                                {{ $tuitionPost->subject->name }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-graduation-cap mr-1"></i>
                                {{ $tuitionPost->class_level }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                <i class="fas fa-video mr-1"></i>
                                {{ ucfirst($tuitionPost->teaching_mode) }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-dollar-sign mr-1"></i>
                                ${{ $tuitionPost->budget_min }} - ${{ $tuitionPost->budget_max }}/hour
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $tuitionPost->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($tuitionPost->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Description -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">Description</h2>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 leading-relaxed">{{ $tuitionPost->description }}</p>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">Requirements</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">Subject</h3>
                                <p class="text-gray-700">{{ $tuitionPost->subject->name }}</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Class Level</h3>
                                <p class="text-gray-700">{{ $tuitionPost->class_level }}</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Teaching Mode</h3>
                                <p class="text-gray-700">{{ ucfirst($tuitionPost->teaching_mode) }}</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Budget Range</h3>
                                <p class="text-gray-700">${{ $tuitionPost->budget_min }} - ${{ $tuitionPost->budget_max }}/hour</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Location</h3>
                                <p class="text-gray-700">{{ $tuitionPost->location }}</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Availability</h3>
                                <p class="text-gray-700">{{ implode(', ', array_map('ucfirst', $tuitionPost->availability)) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Applications -->
                @auth
                    @if(auth()->user()->isTutor())
                        <div class="bg-white rounded-lg shadow-md">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h2 class="text-xl font-semibold text-gray-900">Applications</h2>
                            </div>
                            <div class="p-6">
                                @if($tuitionPost->applications->count() > 0)
                                    <div class="space-y-4">
                                        @foreach($tuitionPost->applications as $application)
                                        <div class="border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <h3 class="font-semibold text-gray-900">{{ $application->tutor->user->name }}</h3>
                                                    <p class="text-sm text-gray-600">{{ $application->tutor->qualification }}</p>
                                                    <p class="text-sm text-gray-600">${{ $application->proposed_rate }}/hour</p>
                                                </div>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $application->status === 'accepted' ? 'bg-green-100 text-green-800' : ($application->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                    {{ ucfirst($application->status) }}
                                                </span>
                                            </div>
                                            <p class="text-gray-700 mt-2">{{ $application->message }}</p>
                                            @if($application->status === 'pending')
                                            <div class="mt-3 flex space-x-2">
                                                <form method="POST" action="{{ route('tuition-posts.apply') }}" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="application_id" value="{{ $application->id }}">
                                                    <input type="hidden" name="action" value="accept">
                                                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">Accept</button>
                                                </form>
                                                <form method="POST" action="{{ route('tuition-posts.apply') }}" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="application_id" value="{{ $application->id }}">
                                                    <input type="hidden" name="action" value="reject">
                                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Reject</button>
                                                </form>
                                            </div>
                                            @endif
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-500 text-center py-4">No applications yet</p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endauth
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
                                <i class="fas fa-user text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-700">{{ $tuitionPost->user->name }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-700">{{ $tuitionPost->user->email }}</span>
                            </div>
                            @if($tuitionPost->user->phone)
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-700">{{ $tuitionPost->user->phone }}</span>
                            </div>
                            @endif
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-700">{{ $tuitionPost->location }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                @auth
                    @if(auth()->user()->isTutor())
                        @if($tuitionPost->status === 'open')
                            <div class="bg-white rounded-lg shadow-md">
                                <div class="p-6">
                                    <button onclick="document.getElementById('applyModal').classList.remove('hidden')" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-red-700 transition-colors flex items-center justify-center">
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Apply for this Job
                                    </button>
                                </div>
                            </div>
                        @endif
                    @elseif(auth()->user()->isStudent() && $tuitionPost->user_id === auth()->id())
                        <div class="bg-white rounded-lg shadow-md">
                            <div class="p-6">
                                <a href="{{ route('tuition-posts.my-posts') }}" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-red-700 transition-colors flex items-center justify-center">
                                    <i class="fas fa-list mr-2"></i>
                                    My Tuition Posts
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="p-6">
                            <a href="{{ route('register', ['role' => 'tutor']) }}" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-red-700 transition-colors flex items-center justify-center">
                                <i class="fas fa-user-plus mr-2"></i>
                                Register to Apply
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Apply Modal -->
@auth
    @if(auth()->user()->isTutor())
    <div id="applyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Apply for this Tuition Post</h3>
                <form method="POST" action="{{ route('tuition-posts.apply') }}">
                    @csrf
                    <input type="hidden" name="tuition_post_id" value="{{ $tuitionPost->id }}">
                    <div class="mb-4">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea id="message" name="message" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary" placeholder="Explain why you're the best fit for this position..."></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="proposed_rate" class="block text-sm font-medium text-gray-700 mb-2">Proposed Rate ($/hour)</label>
                        <input type="number" id="proposed_rate" name="proposed_rate" min="{{ $tuitionPost->budget_min }}" max="{{ $tuitionPost->budget_max }}" step="0.01" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary" value="{{ $tuitionPost->budget_min }}">
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="document.getElementById('applyModal').classList.add('hidden')" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                            Cancel
                        </button>
                        <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700">
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endauth
@endsection
