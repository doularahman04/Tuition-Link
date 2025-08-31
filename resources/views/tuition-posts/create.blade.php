@extends('layouts.app')

@section('title', 'Create Tuition Post - TutionLink')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">Create Tuition Post</h1>
                <p class="text-gray-600 mt-1">Post your tuition requirements to find the perfect tutor</p>
            </div>
            
            <form class="p-6" method="POST" action="{{ route('tuition-posts.store') }}">
                @csrf
                
                <div class="space-y-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                        <input type="text" id="title" name="title" required 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('title') border-red-500 @enderror"
                               placeholder="e.g., Need help with Calculus" value="{{ old('title') }}">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <select id="subject_id" name="subject_id" required 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('subject_id') border-red-500 @enderror">
                            <option value="">Select a subject</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }} ({{ $subject->category }})
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4" required 
                                  class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('description') border-red-500 @enderror"
                                  placeholder="Describe your requirements, topics you need help with, and any specific preferences...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Class Level -->
                    <div>
                        <label for="class_level" class="block text-sm font-medium text-gray-700 mb-2">Class Level</label>
                        <select id="class_level" name="class_level" required 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('class_level') border-red-500 @enderror">
                            <option value="">Select class level</option>
                            <option value="Primary School" {{ old('class_level') == 'Primary School' ? 'selected' : '' }}>Primary School</option>
                            <option value="Middle School" {{ old('class_level') == 'Middle School' ? 'selected' : '' }}>Middle School</option>
                            <option value="High School" {{ old('class_level') == 'High School' ? 'selected' : '' }}>High School</option>
                            <option value="University" {{ old('class_level') == 'University' ? 'selected' : '' }}>University</option>
                            <option value="Graduate" {{ old('class_level') == 'Graduate' ? 'selected' : '' }}>Graduate</option>
                            <option value="Adult Learning" {{ old('class_level') == 'Adult Learning' ? 'selected' : '' }}>Adult Learning</option>
                        </select>
                        @error('class_level')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Teaching Mode -->
                    <div>
                        <label for="teaching_mode" class="block text-sm font-medium text-gray-700 mb-2">Teaching Mode</label>
                        <select id="teaching_mode" name="teaching_mode" required 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('teaching_mode') border-red-500 @enderror">
                            <option value="">Select teaching mode</option>
                            <option value="online" {{ old('teaching_mode') == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="offline" {{ old('teaching_mode') == 'offline' ? 'selected' : '' }}>Offline</option>
                            <option value="both" {{ old('teaching_mode') == 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                        @error('teaching_mode')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Budget Range -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="budget_min" class="block text-sm font-medium text-gray-700 mb-2">Minimum Budget ($/hour)</label>
                            <input type="number" id="budget_min" name="budget_min" required min="5" step="0.01"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('budget_min') border-red-500 @enderror"
                                   placeholder="Min" value="{{ old('budget_min') }}">
                            @error('budget_min')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="budget_max" class="block text-sm font-medium text-gray-700 mb-2">Maximum Budget ($/hour)</label>
                            <input type="number" id="budget_max" name="budget_max" required min="5" step="0.01"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('budget_max') border-red-500 @enderror"
                                   placeholder="Max" value="{{ old('budget_max') }}">
                            @error('budget_max')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <input type="text" id="location" name="location" required 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-primary focus:border-primary @error('location') border-red-500 @enderror"
                               placeholder="e.g., New York, NY" value="{{ old('location') }}">
                        @error('location')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Availability -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Availability</label>
                        <div class="grid grid-cols-2 gap-2">
                            @php
                                $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            @endphp
                            @foreach($days as $day)
                            <label class="flex items-center">
                                <input type="checkbox" name="availability[]" value="{{ $day }}" 
                                       class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
                                       {{ in_array($day, old('availability', [])) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700 capitalize">{{ $day }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('availability')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('tuition-posts.index') }}" 
                           class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition-colors">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="bg-primary text-white px-6 py-2 rounded-md hover:bg-red-700 transition-colors flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Create Post
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Auto-fill max budget when min budget changes
    document.getElementById('budget_min').addEventListener('change', function() {
        const minBudget = parseFloat(this.value);
        const maxBudgetField = document.getElementById('budget_max');
        if (minBudget && !maxBudgetField.value) {
            maxBudgetField.value = minBudget + 10;
        }
    });
</script>
@endsection
