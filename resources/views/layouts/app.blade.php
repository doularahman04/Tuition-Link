<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TutionLink - Find Your Perfect Tutor')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#dc2626', // Red
                        secondary: '#1e3a8a', // Dark blue
                        gray: {
                            50: '#f9fafb',
                            100: '#f3f4f6',
                            200: '#e5e7eb',
                            300: '#d1d5db',
                            400: '#9ca3af',
                            500: '#6b7280',
                            600: '#4b5563',
                            700: '#374151',
                            800: '#1f2937',
                            900: '#111827',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-800">TutionLink</span>
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex space-x-8">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-primary transition-colors">Dashboard</a>
                            <a href="{{ route('admin.users') }}" class="text-gray-600 hover:text-primary transition-colors">Users</a>
                            <a href="{{ route('admin.tuition-posts') }}" class="text-gray-600 hover:text-primary transition-colors">Tuition Posts</a>
                        @elseif(auth()->user()->isTutor())
                            <a href="{{ route('tutor.dashboard') }}" class="text-gray-600 hover:text-primary transition-colors">Dashboard</a>
                            <a href="{{ route('tutor.profile') }}" class="text-gray-600 hover:text-primary transition-colors">Profile</a>
                            <a href="{{ route('tuition-posts.index') }}" class="text-gray-600 hover:text-primary transition-colors">Find Jobs</a>
                        @else
                            <a href="{{ route('student.dashboard') }}" class="text-gray-600 hover:text-primary transition-colors">Dashboard</a>
                            <a href="{{ route('tuition-posts.create') }}" class="text-gray-600 hover:text-primary transition-colors">Post Tuition</a>
                            <a href="{{ route('tutors.index') }}" class="text-gray-600 hover:text-primary transition-colors">Find Tutors</a>
                        @endif
                    @else
                        <a href="{{ route('home') }}" class="text-gray-600 hover:text-primary transition-colors">Home</a>
                        <a href="{{ route('tutors.index') }}" class="text-gray-600 hover:text-primary transition-colors">Find Tutors</a>
                        <a href="{{ route('tuition-posts.index') }}" class="text-gray-600 hover:text-primary transition-colors">Find Jobs</a>
                    @endauth
                </nav>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="relative">
                            <button id="notificationBtn" class="text-gray-600 hover:text-primary transition-colors">
                                <i class="fas fa-bell"></i>
                                <span id="notificationCount" class="absolute -top-1 -right-1 bg-primary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                            </button>
                        </div>
                        <div class="relative">
                            <button id="userMenuBtn" class="flex items-center space-x-2 text-gray-600 hover:text-primary transition-colors">
                                <span>{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div id="userMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 hidden">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                <a href="{{ route('messages.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Messages</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary transition-colors">Sign In</a>
                        <a href="{{ route('register') }}" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-secondary text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <span class="text-xl font-bold">TutionLink</span>
                    </div>
                    <p class="text-gray-300 text-sm">
                        Connecting students with qualified tutors for better learning outcomes.
                    </p>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">For Students</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="{{ route('tutors.index') }}" class="hover:text-white transition-colors">Find Tutors</a></li>
                        <li><a href="{{ route('subjects.index') }}" class="hover:text-white transition-colors">Browse Subjects</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">How It Works</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">For Tutors</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="{{ route('register') }}?role=tutor" class="hover:text-white transition-colors">Become a Tutor</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Tutor Resources</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Success Stories</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Support</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-300">
                <p>&copy; {{ date('Y') }} TutionLink. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // User menu toggle
        document.getElementById('userMenuBtn')?.addEventListener('click', function() {
            document.getElementById('userMenu').classList.toggle('hidden');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('userMenu');
            const userMenuBtn = document.getElementById('userMenuBtn');
            
            if (userMenu && !userMenu.contains(event.target) && !userMenuBtn.contains(event.target)) {
                userMenu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
