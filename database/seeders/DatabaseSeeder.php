<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Enrollment;
use App\Models\UserProgress;
use App\Models\LessonProgress;
use App\Models\UserQuizAttempt;
use App\Models\UserAnswer;
use App\Models\Badge;
use App\Models\UserBadge;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // -------------------------
        // 1. Create a user
        // -------------------------
        $user = User::firstOrCreate(
            ['email' => 'perryweb17@gmail.com'],
            ['name' => 'Perry Web', 'password' => bcrypt('12345678')]
        );

        // -------------------------
        // 2. Create Course
        // -------------------------
        $course = Course::create([
            'name' => 'Web Development',
            'slug' => 'web-development-v1',
            'description' => 'Learn full-stack web development from scratch.',
            'price' => 199.99,
            'version' => '1.0',
            'published' => true,
            'meta' => json_encode(['level' => 'beginner']),
        ]);

        // -------------------------
        // 3. Create Modules
        // -------------------------
        $modules = [
            ['title' => 'HTML Basics', 'slug' => 'html-basics', 'description' => 'Learn HTML structure.'],
            ['title' => 'CSS Styling', 'slug' => 'css-styling', 'description' => 'Style your pages with CSS.'],
            ['title' => 'JavaScript Fundamentals', 'slug' => 'js-fundamentals', 'description' => 'Add interactivity using JS.'],
        ];

        foreach ($modules as $index => $mod) {
            $module = Module::create(array_merge($mod, [
                'course_id' => $course->id,
                'order' => $index + 1,
                'published' => true
            ]));

            // -------------------------
            // 4. Create Lessons for Module
            // -------------------------
            $lessons = [
                [
                    'title' => "{$mod['title']} - Lesson 1",
                    'slug' => Str::slug("{$mod['title']}-lesson-1"),
                    'content' => "Content for {$mod['title']} lesson 1",
                    'content_type' => 'text',
                    'order' => 1,
                    'duration_seconds' => 300,
                    'attachments' => [
                        'images' => [
                            [
                                'url' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c',
                                'name' => 'Laravel routes code'
                            ],
                            [
                                'url' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4',
                                'name' => 'PHP code example'
                            ]
                        ],
                        'links' => [
                            [
                                'url' => 'https://laravel.com/docs/routing',
                                'title' => 'Official Routing Documentation'
                            ],
                            [
                                'url' => 'https://laracasts.com',
                                'title' => 'Laravel Video Tutorials'
                            ],
                            [
                                'url' => 'https://github.com/laravel/laravel',
                                'title' => 'Laravel GitHub Repository'
                            ]
                        ]
                    ]
                ],
                [
                    'title' => "{$mod['title']} - Lesson 2",
                    'slug' => Str::slug("{$mod['title']}-lesson-2"),
                    'content' => "Content for {$mod['title']} lesson 2",
                    'content_type' => 'text',
                    'order' => 2,
                    'duration_seconds' => 400,
                    'attachments' => [
                        'images' => [], // Empty if no images
                        'links' => []   // Empty if no links
                    ]
                ],
            ];

            foreach ($lessons as $lessonData) {
                $lesson = Lesson::create(array_merge($lessonData, [
                    'module_id' => $module->id,
                    'published' => true
                ]));

                // -------------------------
                // 5. Create a Quiz for each Lesson
                // -------------------------
                $quiz = Quiz::create([
                    'lesson_id' => $lesson->id,
                    'title' => "{$lesson->title} Quiz",
                    'passing_score' => 70,
                    'time_limit_seconds' => 600,
                    'attempts_allowed' => 3,
                ]);

                // -------------------------
                // 6. Create Questions & Answers
                // -------------------------
                for ($q = 1; $q <= 3; $q++) {
                    $question = Question::create([
                        'quiz_id' => $quiz->id,
                        'text' => "Question $q for {$lesson->title}",
                        'points' => 1,
                        'order' => $q
                    ]);

                    // 4 options
                    for ($a = 1; $a <= 4; $a++) {
                        Answer::create([
                            'question_id' => $question->id,
                            'text' => "Answer $a for Question $q",
                            'is_correct' => ($a === 1), // first one correct
                            'order' => $a
                        ]);
                    }
                }
            }
        }

        // -------------------------
        // 7. Enrollment for user
        // -------------------------
        $enrollment = Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'purchased_at' => now(),
            'price_paid' => $course->price,
            'active' => true,
            'certificate_issued' => false,
        ]);

        // -------------------------
        // 8. Initial User Progress & Lesson Progress
        // -------------------------
        foreach ($course->modules as $module) {
            foreach ($module->lessons as $lesson) {
                UserProgress::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'module_id' => $module->id,
                    'lesson_id' => $lesson->id,
                    'type' => 'lesson',
                    'status' => 'not_started',
                    'percent' => 0
                ]);

                LessonProgress::create([
                    'user_id' => $user->id,
                    'lesson_id' => $lesson->id,
                    'completed' => false,
                    'time_spent_seconds' => 0
                ]);
            }

            // Module progress
            UserProgress::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'module_id' => $module->id,
                'type' => 'module',
                'status' => 'not_started',
                'percent' => 0
            ]);
        }

        // Course progress
        UserProgress::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'type' => 'course',
            'status' => 'not_started',
            'percent' => 0
        ]);

        // -------------------------
        // 9. Award a Badge
        // -------------------------
        $badge = Badge::firstOrCreate([
            'name' => 'Beginner Web Developer',
            'slug' => 'beginner-web-developer',
        ], [
            'description' => 'Completed first course',
            'level' => 'bronze',
        ]);

        UserBadge::create([
            'user_id' => $user->id,
            'badge_id' => $badge->id,
            'awarded_at' => now()
        ]);
    }
}
