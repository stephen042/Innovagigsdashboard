<x-layouts.app :title="__('Web Development Course')"> {{-- make the title come from db course title --}}
    <style>
        /* HERO */
        .course-hero {
            position: relative;
            width: 100%;
            height: 260px;
            overflow: hidden;
        }

        .course-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .course-hero-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-end;
            padding: 2rem;
            background: linear-gradient(to top, rgba(0, 0, 0, .6), transparent);
        }

        .course-hero-overlay h1 {
            font-size: 2rem;
            font-weight: 700;
        }

        /* LESSON PANEL */
        .lesson-panel {
            border-radius: 12px;
            /* padding: 2rem; */
            /* box-shadow: 0 10px 30px rgba(39, 39, 39, 0.08); */
        }

        .lesson-content {
            margin-top: 1rem;
            line-height: 1.7;
        }

        .lesson-nav {
            margin-top: 2rem;
            display: flex;
            justify-content: flex-end;
        }

        .lesson-nav button {
            padding: 0.6rem 1.4rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 0, 0, 0.15);
            cursor: pointer;
        }

        /* TOC */
        .toc-panel {
            padding: 1.5rem;
            border-radius: 12px;
            /* box-shadow: 0 10px 30px rgba(255, 255, 255, 0.08); */
        }

        .toc-panel ul {
            margin-top: 1rem;
            list-style: none;
            padding: 0;
        }

        .toc-panel li {
            padding: 0.5rem 0;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .toc-panel li.active {
            font-weight: 600;
        }
    </style>

    @php
    $course = (object) [
    'id' => 1,
    'slug' => 'introduction-to-web-development',
    'title' => 'Introduction to Web Development',
    'description' => 'Learn the basics of web development including HTML, CSS, and JavaScript.',
    'category' => 'Web Development',
    'creator' => 'John Doe'
    ];
    @endphp

    {{-- COURSE DETAILS --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mt-8">

        <!-- Main Learning Area -->
        <div class="lg:col-span-3">

            <div class="lesson-panel border border-gray-200 dark:border-zinc-700">
                {{-- HERO --}}
                <div class="course-hero">
                    <img src="https://picsum.photos/600/400?random=3" alt="{{ $course->title }}">
                    <div class="course-hero-overlay">
                        <h1 class="text-white">
                            {{ $course->title }}
                        </h1>
                    </div>
                </div>
                <hr style="margin: 20px">
                <div class="p-6 md:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4 pb-2 border-b-4 border-blue-500">Pro Tip</h2>
                    <div class="h-1 w-16 bg-blue-500 rounded mb-6"></div>
                    
                    <div class="space-y-4 text-gray-700 dark:text-gray-300 mb-8">
                        <p class="leading-relaxed text-lg">
                            Welcome to {{ $course->title }}! This comprehensive course is designed to help you master the fundamentals of web development from scratch.
                        </p>
                        
                        <p class="leading-relaxed text-lg">
                            Whether you're a complete beginner or looking to refresh your skills, this course provides everything you need to build real, functional websites. Don't worry if concepts feel challenging at first, feel free to go through the course as many times as you need. Our beginner-friendly approach is designed for you to learn at your own pace and revisit lessons anytime!
                        </p>
                        
                        <ol class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-4 my-6 rounded list-decimal list-inside space-y-2">
                            <li class="font-semibold text-blue-900 dark:text-blue-300">
                                Important: Take your time with each module. This is a marathon, not a sprint.
                            </li>
                            <li class="text-sm text-blue-800 dark:text-blue-200">
                                Complete all lessons and practice the exercises to get the most value from this course.
                            </li>
                        </ol>
                    </div>

                    <div class="lesson-nav pt-6 ">
                        <a href="{{ route('lessons', [$course->slug]) }}"
                            class="inline-flex items-center px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors duration-200">
                            Start Learning →
                        </a>
                    </div>
                </div>

            </div>

        </div>

        <!-- Table of Contents -->
        <div class="lg:col-span-1">
            <div class="toc-panel border border-gray-200 dark:border-zinc-700">
                <h3 class="text-gray-900 dark:text-white">Course Modules</h3>

                <ul id="toc">
                    <li data-index="0" class="active">Overview</li>
                    <li data-index="1">HTML Basics</li>
                    <li data-index="2">CSS Styling</li>
                    <li data-index="3">JavaScript Fundamentals</li>
                    <li data-index="4">Build Your First Website</li>
                </ul>
            </div>
        </div>

    </div>
    {{--
    [ FIXED TOP BAR ]
    ← Previous | Course Title | Module Title | Next →

    [ VIDEO PLAYER ]

    [ MODULE CONTENT ]
    - Explanation text
    - Copyable code blocks
    - Notes

    [ OPTIONAL ]
    - Progress indicator
    - Mark complete . --}}

</x-layouts.app>