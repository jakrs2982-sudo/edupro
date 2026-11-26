<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Category;
use App\Models\Course;
use App\Models\LiveClass;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Admin',     'admin@edupro.test',   'admin'],
            ['Rahim Sir', 'teacher@edupro.test', 'teacher'],
            ['Md Mehedi', 'student@edupro.test', 'student'],
        ] as [$name, $email, $role]) {
            User::updateOrCreate(['email' => $email], ['name' => $name, 'role' => $role, 'password' => '12345678']);
        }

        $prog = Category::firstOrCreate(['name_en' => 'Programming'], ['name_bn' => 'প্রোগ্রামিং']);
        $web  = Category::firstOrCreate(['name_en' => 'Web Development'], ['name_bn' => 'ওয়েব ডেভেলপমেন্ট']);
        $off  = Category::firstOrCreate(['name_en' => 'Office Applications'], ['name_bn' => 'অফিস অ্যাপ্লিকেশন']);

        $teacher = User::where('email', 'teacher@edupro.test')->first();
        $student = User::where('email', 'student@edupro.test')->first();

        $courses = [];
        foreach ([
            ['Java Programming', 'জাভা প্রোগ্রামিং', $prog, 1500, 'beginner'],
            ['PHP and Laravel', 'পিএইচপি ও ল্যারাভেল', $web, 2000, 'intermediate'],
            ['Microsoft Excel', 'মাইক্রোসফট এক্সেল', $off, 0, 'beginner'],
        ] as [$en, $bn, $cat, $price, $level]) {
            $course = Course::firstOrCreate(['title_en' => $en], [
                'title_bn' => $bn, 'category_id' => $cat->id, 'teacher_id' => $teacher?->id,
                'price' => $price, 'level' => $level, 'status' => 'published',
                'description' => 'A practical course with lessons, live classes, assignments and quizzes.',
            ]);
            $courses[$en] = $course;

            if ($student && $en !== 'Microsoft Excel') {
                $course->students()->syncWithoutDetaching([$student->id]);
            }
        }

        // নমুনা কনটেন্ট (Java কোর্সে), যাতে শিক্ষার্থীর পেজ টেস্ট করা যায়
        $java = $courses['Java Programming'];

        foreach ([
            [1, 'What is Java?', 'Java is a popular programming language used for apps, websites and games.'],
            [2, 'Variables and data types', 'Variables store values. Common types are int, double, boolean and String.'],
            [3, 'Your first program', 'Every Java program starts from the main method.'],
        ] as [$pos, $title, $content]) {
            $java->lessons()->firstOrCreate(['title' => $title], ['position' => $pos, 'content' => $content]);
        }

        LiveClass::firstOrCreate(['course_id' => $java->id, 'title' => 'Java Q&A session'], [
            'starts_at' => now()->addDay()->setTime(20, 0),
            'duration_minutes' => 60,
            'room' => 'edupro-java-demo',
        ]);

        Assignment::firstOrCreate(['course_id' => $java->id, 'title' => 'Write about variables'], [
            'description' => 'In your own words, explain what a variable is and give two examples.',
            'due_at' => now()->addDays(7),
            'max_marks' => 20,
        ]);

        $quiz = Quiz::firstOrCreate(['course_id' => $java->id, 'title' => 'Java basics quiz']);
        if ($quiz->questions()->count() === 0) {
            $quiz->questions()->createMany([
                ['question' => 'Which keyword creates a whole number variable?', 'option_a' => 'int', 'option_b' => 'text', 'option_c' => 'num', 'option_d' => 'var1', 'correct' => 'a'],
                ['question' => 'Every Java program starts from which method?', 'option_a' => 'start', 'option_b' => 'main', 'option_c' => 'run', 'option_d' => 'begin', 'correct' => 'b'],
            ]);
        }
    }
}
