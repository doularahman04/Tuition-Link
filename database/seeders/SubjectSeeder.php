<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            // Science
            ['name' => 'Mathematics', 'category' => 'Science', 'description' => 'Advanced mathematics including algebra, calculus, and geometry'],
            ['name' => 'Physics', 'category' => 'Science', 'description' => 'Physical sciences and mechanics'],
            ['name' => 'Chemistry', 'category' => 'Science', 'description' => 'Chemical sciences and reactions'],
            ['name' => 'Biology', 'category' => 'Science', 'description' => 'Life sciences and living organisms'],
            
            // Languages
            ['name' => 'English', 'category' => 'Languages', 'description' => 'English language and literature'],
            ['name' => 'Spanish', 'category' => 'Languages', 'description' => 'Spanish language and culture'],
            ['name' => 'French', 'category' => 'Languages', 'description' => 'French language and culture'],
            ['name' => 'German', 'category' => 'Languages', 'description' => 'German language and culture'],
            ['name' => 'Arabic', 'category' => 'Languages', 'description' => 'Arabic language and culture'],
            
            // Arts & Humanities
            ['name' => 'History', 'category' => 'Arts & Humanities', 'description' => 'World history and historical events'],
            ['name' => 'Geography', 'category' => 'Arts & Humanities', 'description' => 'Physical and human geography'],
            ['name' => 'Literature', 'category' => 'Arts & Humanities', 'description' => 'Literary studies and analysis'],
            ['name' => 'Philosophy', 'category' => 'Arts & Humanities', 'description' => 'Philosophical thinking and logic'],
            
            // Computer Science
            ['name' => 'Programming', 'category' => 'Computer Science', 'description' => 'Computer programming and coding'],
            ['name' => 'Web Development', 'category' => 'Computer Science', 'description' => 'Web design and development'],
            ['name' => 'Database Management', 'category' => 'Computer Science', 'description' => 'Database systems and SQL'],
            
            // Business
            ['name' => 'Economics', 'category' => 'Business', 'description' => 'Economic theory and principles'],
            ['name' => 'Accounting', 'category' => 'Business', 'description' => 'Financial accounting and bookkeeping'],
            ['name' => 'Marketing', 'category' => 'Business', 'description' => 'Marketing strategies and principles'],
            
            // Music & Arts
            ['name' => 'Music Theory', 'category' => 'Music & Arts', 'description' => 'Musical theory and composition'],
            ['name' => 'Piano', 'category' => 'Music & Arts', 'description' => 'Piano lessons and performance'],
            ['name' => 'Guitar', 'category' => 'Music & Arts', 'description' => 'Guitar lessons and techniques'],
            ['name' => 'Drawing', 'category' => 'Music & Arts', 'description' => 'Art and drawing techniques'],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}
