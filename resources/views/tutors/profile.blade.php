@extends('layouts.app')

@section('title', 'Edit Profile - Tutor Dashboard')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Profile</h1>
        <p class="text-gray-600 mt-2">Update your tutor profile information.</p>
    </div>

    <div class="bg-white rounded-lg shadow-md">
        <form method="POST" action="{{ route('tutor.profile.update') }}" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Bio -->
                <div>
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                    <textarea id="bio" name="bio" rows="4" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('bio') border-red-500 @enderror"
                        placeholder="Tell students about your teaching experience and approach...">{{ old('bio', $tutor->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Qualification -->
                <div>
                    <label for="qualification" class="block text-sm font-medium text-gray-700 mb-2">Qualification</label>
                    <input type="text" id="qualification" name="qualification" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('qualification') border-red-500 @enderror"
                        placeholder="e.g., PhD in Mathematics, University of California" value="{{ old('qualification', $tutor->qualification) }}">
                    @error('qualification')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Experience Years -->
                <div>
                    <label for="experience_years" class="block text-sm font-medium text-gray-700 mb-2">Years of Experience</label>
                    <input type="number" id="experience_years" name="experience_years" min="0" max="50"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('experience_years') border-red-500 @enderror"
                        placeholder="5" value="{{ old('experience_years', $tutor->experience_years) }}">
                    @error('experience_years')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Hourly Rate -->
                <div>
                    <label for="hourly_rate" class="block text-sm font-medium text-gray-700 mb-2">Hourly Rate ($)</label>
                    <input type="number" id="hourly_rate" name="hourly_rate" min="0" step="0.01"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('hourly_rate') border-red-500 @enderror"
                        placeholder="40.00" value="{{ old('hourly_rate', $tutor->hourly_rate) }}">
                    @error('hourly_rate')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teaching Mode -->
                <div>
                    <label for="teaching_mode" class="block text-sm font-medium text-gray-700 mb-2">Teaching Mode</label>
                    <select id="teaching_mode" name="teaching_mode" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('teaching_mode') border-red-500 @enderror">
                        <option value="">Select teaching mode</option>
                        <option value="online" {{ old('teaching_mode', $tutor->teaching_mode) == 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ old('teaching_mode', $tutor->teaching_mode) == 'offline' ? 'selected' : '' }}>Offline</option>
                        <option value="both" {{ old('teaching_mode', $tutor->teaching_mode) == 'both' ? 'selected' : '' }}>Both</option>
                    </select>
                    @error('teaching_mode')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                    <input type="text" id="location" name="location" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('location') border-red-500 @enderror"
                        placeholder="e.g., New York, NY" value="{{ old('location', $tutor->location) }}">
                    @error('location')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Subjects -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subjects You Teach</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($subjects as $subject)
                        <label class="flex items-center">
                            <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" 
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
                                {{ in_array($subject->id, old('subjects', $tutor->subjects->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-gray-700">{{ $subject->name }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('subjects')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('tutor.dashboard') }}" 
                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" 
                        class="bg-primary text-white px-6 py-2 rounded-md hover:bg-red-700 transition-colors">
                        Update Profile
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
