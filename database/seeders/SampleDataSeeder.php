<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tutor;
use App\Models\Subject;
use App\Models\TuitionPost;
use App\Models\Application;
use App\Models\Review;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample students only if they don't exist
        $students = [
            [
                'name' => 'John Smith',
                'email' => 'john@example.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'phone' => '+1234567890',
                'address' => '123 Main St, City, State',
                'email_verified' => true,
                'phone_verified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah@example.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'phone' => '+1234567891',
                'address' => '456 Oak Ave, City, State',
                'email_verified' => true,
                'phone_verified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Mike Wilson',
                'email' => 'mike@example.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'phone' => '+1234567892',
                'address' => '789 Pine Rd, City, State',
                'email_verified' => true,
                'phone_verified' => true,
                'is_active' => true,
            ],
        ];

        foreach ($students as $studentData) {
            if (!User::where('email', $studentData['email'])->exists()) {
                User::create($studentData);
            }
        }

        // Create sample tutors only if they don't exist
        $tutors = [
            [
                'name' => 'Dr. Emily Brown',
                'email' => 'emily@example.com',
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '+1234567893',
                'address' => '321 College Blvd, City, State',
                'email_verified' => true,
                'phone_verified' => true,
                'is_active' => true,
                'tutor_data' => [
                    'bio' => 'Experienced mathematics tutor with 8 years of teaching experience. Specialized in calculus and algebra.',
                    'qualification' => 'PhD in Mathematics, University of California',
                    'experience_years' => 8,
                    'hourly_rate' => 45.00,
                    'teaching_mode' => 'both',
                    'location' => 'Los Angeles, CA',
                    'availability' => ['monday', 'wednesday', 'friday', 'saturday'],
                    'is_verified' => true,
                    'is_active' => true,
                ]
            ],
            [
                'name' => 'Prof. David Chen',
                'email' => 'david@example.com',
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '+1234567894',
                'address' => '654 University Dr, City, State',
                'email_verified' => true,
                'phone_verified' => true,
                'is_active' => true,
                'tutor_data' => [
                    'bio' => 'Physics expert with strong background in both theoretical and experimental physics.',
                    'qualification' => 'MSc in Physics, MIT',
                    'experience_years' => 5,
                    'hourly_rate' => 40.00,
                    'teaching_mode' => 'online',
                    'location' => 'New York, NY',
                    'availability' => ['tuesday', 'thursday', 'sunday'],
                    'is_verified' => true,
                    'is_active' => true,
                ]
            ],
            [
                'name' => 'Lisa Rodriguez',
                'email' => 'lisa@example.com',
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '+1234567895',
                'address' => '987 Education St, City, State',
                'email_verified' => true,
                'phone_verified' => true,
                'is_active' => true,
                'tutor_data' => [
                    'bio' => 'English literature specialist with expertise in creative writing and essay composition.',
                    'qualification' => 'MA in English Literature, Stanford University',
                    'experience_years' => 6,
                    'hourly_rate' => 35.00,
                    'teaching_mode' => 'both',
                    'location' => 'Chicago, IL',
                    'availability' => ['monday', 'tuesday', 'friday', 'saturday'],
                    'is_verified' => true,
                    'is_active' => true,
                ]
            ],
            [
                'name' => 'Dr. Robert Kim',
                'email' => 'robert@example.com',
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '+1234567896',
                'address' => '147 Science Ave, City, State',
                'email_verified' => true,
                'phone_verified' => true,
                'is_active' => true,
                'tutor_data' => [
                    'bio' => 'Chemistry professor with extensive experience in organic and inorganic chemistry.',
                    'qualification' => 'PhD in Chemistry, Harvard University',
                    'experience_years' => 10,
                    'hourly_rate' => 50.00,
                    'teaching_mode' => 'offline',
                    'location' => 'Boston, MA',
                    'availability' => ['wednesday', 'thursday', 'saturday'],
                    'is_verified' => true,
                    'is_active' => true,
                ]
            ],
        ];

        foreach ($tutors as $tutorData) {
            if (!User::where('email', $tutorData['email'])->exists()) {
                $tutorUser = User::create(array_diff_key($tutorData, ['tutor_data' => '']));
                Tutor::create(array_merge(['user_id' => $tutorUser->id], $tutorData['tutor_data']));
            }
        }

        // Get subjects for tuition posts
        $subjects = Subject::all();

        // Create sample tuition posts only if they don't exist
        $tuitionPosts = [
            [
                'user_id' => User::where('email', 'john@example.com')->first()->id,
                'subject_id' => $subjects->where('name', 'Mathematics')->first()->id,
                'title' => 'Need help with Calculus',
                'description' => 'I am struggling with calculus concepts, particularly derivatives and integrals. Looking for a patient tutor who can explain complex topics in simple terms.',
                'class_level' => 'University',
                'teaching_mode' => 'both',
                'budget_min' => 30,
                'budget_max' => 50,
                'location' => 'Los Angeles, CA',
                'availability' => ['monday', 'wednesday', 'friday'],
                'status' => 'open',
                'is_approved' => true,
            ],
            [
                'user_id' => User::where('email', 'sarah@example.com')->first()->id,
                'subject_id' => $subjects->where('name', 'Physics')->first()->id,
                'title' => 'Physics homework help needed',
                'description' => 'Need assistance with physics homework and exam preparation. Topics include mechanics and thermodynamics.',
                'class_level' => 'High School',
                'teaching_mode' => 'online',
                'budget_min' => 25,
                'budget_max' => 40,
                'location' => 'New York, NY',
                'availability' => ['tuesday', 'thursday', 'sunday'],
                'status' => 'open',
                'is_approved' => true,
            ],
            [
                'user_id' => User::where('email', 'mike@example.com')->first()->id,
                'subject_id' => $subjects->where('name', 'English')->first()->id,
                'title' => 'Essay writing assistance',
                'description' => 'Looking for help with essay writing and improving my writing skills. Need guidance on structure, grammar, and style.',
                'class_level' => 'University',
                'teaching_mode' => 'both',
                'budget_min' => 20,
                'budget_max' => 35,
                'location' => 'Chicago, IL',
                'availability' => ['monday', 'friday', 'saturday'],
                'status' => 'open',
                'is_approved' => true,
            ],
        ];

        foreach ($tuitionPosts as $postData) {
            if (!TuitionPost::where('title', $postData['title'])->exists()) {
                TuitionPost::create($postData);
            }
        }

        // Create sample applications only if they don't exist
        $applications = [
            [
                'tuition_post_id' => TuitionPost::where('title', 'Need help with Calculus')->first()->id,
                'tutor_id' => Tutor::whereHas('user', function($q) { $q->where('email', 'emily@example.com'); })->first()->id,
                'message' => 'I have extensive experience teaching calculus and can help you understand the concepts clearly. I use practical examples to make complex topics easier to grasp.',
                'proposed_rate' => 45.00,
                'status' => 'pending',
            ],
            [
                'tuition_post_id' => TuitionPost::where('title', 'Physics homework help needed')->first()->id,
                'tutor_id' => Tutor::whereHas('user', function($q) { $q->where('email', 'david@example.com'); })->first()->id,
                'message' => 'I specialize in physics and can help you with both mechanics and thermodynamics. I offer online sessions that are flexible and effective.',
                'proposed_rate' => 40.00,
                'status' => 'accepted',
            ],
            [
                'tuition_post_id' => TuitionPost::where('title', 'Essay writing assistance')->first()->id,
                'tutor_id' => Tutor::whereHas('user', function($q) { $q->where('email', 'lisa@example.com'); })->first()->id,
                'message' => 'I can help you improve your essay writing skills with personalized feedback and guidance on structure, grammar, and style.',
                'proposed_rate' => 35.00,
                'status' => 'pending',
            ],
        ];

        foreach ($applications as $appData) {
            if (!Application::where('tuition_post_id', $appData['tuition_post_id'])
                           ->where('tutor_id', $appData['tutor_id'])->exists()) {
                Application::create($appData);
            }
        }

        // Create sample reviews only if they don't exist
        $reviews = [
            [
                'student_id' => User::where('email', 'sarah@example.com')->first()->id,
                'tutor_id' => Tutor::whereHas('user', function($q) { $q->where('email', 'david@example.com'); })->first()->id,
                'rating' => 5,
                'comment' => 'Excellent tutor! David explained physics concepts very clearly and helped me understand difficult topics.',
                'is_verified' => true,
            ],
            [
                'student_id' => User::where('email', 'john@example.com')->first()->id,
                'tutor_id' => Tutor::whereHas('user', function($q) { $q->where('email', 'emily@example.com'); })->first()->id,
                'rating' => 4,
                'comment' => 'Great math tutor. Emily is patient and explains complex calculus concepts well.',
                'is_verified' => true,
            ],
        ];

        foreach ($reviews as $reviewData) {
            if (!Review::where('student_id', $reviewData['student_id'])
                      ->where('tutor_id', $reviewData['tutor_id'])->exists()) {
                Review::create($reviewData);
            }
        }

        // Create sample messages only if they don't exist
        $messages = [
            [
                'sender_id' => User::where('email', 'sarah@example.com')->first()->id,
                'receiver_id' => User::where('email', 'david@example.com')->first()->id,
                'message' => 'Hi David, I have a question about the physics homework. Can we schedule a session?',
                'is_read' => false,
            ],
            [
                'sender_id' => User::where('email', 'david@example.com')->first()->id,
                'receiver_id' => User::where('email', 'sarah@example.com')->first()->id,
                'message' => 'Hi Sarah, sure! I can help you with that. When would you like to meet?',
                'is_read' => true,
            ],
        ];

        foreach ($messages as $messageData) {
            if (!Message::where('sender_id', $messageData['sender_id'])
                       ->where('receiver_id', $messageData['receiver_id'])
                       ->where('message', $messageData['message'])->exists()) {
                Message::create($messageData);
            }
        }

        // Create sample notifications only if they don't exist
        $notifications = [
            [
                'user_id' => User::where('email', 'sarah@example.com')->first()->id,
                'type' => 'application_accepted',
                'title' => 'Application Accepted',
                'message' => 'Your application for "Physics homework help needed" has been accepted by David Chen.',
                'data' => json_encode(['tuition_post_id' => 2, 'tutor_id' => 2]),
                'is_read' => false,
                'sent_at' => now(),
            ],
            [
                'user_id' => User::where('email', 'john@example.com')->first()->id,
                'type' => 'new_application',
                'title' => 'New Application',
                'message' => 'You received a new application for your tuition post "Need help with Calculus".',
                'data' => json_encode(['tuition_post_id' => 1, 'tutor_id' => 1]),
                'is_read' => false,
                'sent_at' => now(),
            ],
        ];

        foreach ($notifications as $notificationData) {
            if (!Notification::where('user_id', $notificationData['user_id'])
                            ->where('type', $notificationData['type'])
                            ->where('title', $notificationData['title'])->exists()) {
                Notification::create($notificationData);
            }
        }

        // Attach subjects to tutors (only if not already attached)
        $tutors = Tutor::all();
        $subjects = Subject::all();

        foreach ($tutors as $tutor) {
            $randomSubjects = $subjects->random(rand(2, 4));
            foreach ($randomSubjects as $subject) {
                if (!$tutor->subjects()->where('subject_id', $subject->id)->exists()) {
                    $tutor->subjects()->attach($subject->id, [
                        'hourly_rate' => $tutor->hourly_rate + rand(-5, 5),
                        'experience_description' => 'Experienced in teaching ' . $subject->name . ' at various levels.'
                    ]);
                }
            }
        }
    }
}
