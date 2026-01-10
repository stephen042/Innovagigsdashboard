<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

    <!-- Main Learning Area -->
    <div class="lg:col-span-3">

        <div class="lesson-panel border border-gray-200 dark:border-zinc-700">

            {{-- HERO --}}
            <div class="course-hero relative">
                <img src="{{ $course->thumbnail ?? 'https://picsum.photos/800/400' }}" alt="{{ $course->name }}"
                    class="w-full h-64 object-cover rounded-t-lg">

                <div class="absolute inset-0 bg-black/50 flex items-center px-6">
                    <h1 class="text-white font-bold" style="font-size: 30px;">
                        {{ $course->name }}
                        <span class="text-sm opacity-80 ml-2">v{{ $course->version }}</span>
                    </h1>
                </div>
            </div>

            <div class="p-6 md:p-8">

                <h2
                    class="text-2xl font-bold text-gray-900 dark:text-white mb-4 border-b-4 border-blue-500 inline-block">
                    Pro Tip
                </h2>

                <div class="space-y-4 text-gray-700 dark:text-gray-300 mb-8">
                    
                    <p class="leading-relaxed text-lg">
                        Don't worry if concepts feel challenging
                        at first, feel free to go through the course as many times as you need. Our beginner-friendly
                        approach is designed for you to learn at your own pace and revisit lessons anytime!
                    </p>

                    <ol
                        class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-4 my-6 rounded list-decimal list-inside space-y-2">
                        <li class="font-semibold text-blue-900 dark:text-blue-300">
                            Important: Take your time with each module. This is a marathon, not a sprint.
                        </li>
                        <li class="text-sm text-blue-800 dark:text-blue-200">
                            Complete all lessons and practice the exercises to get the most value from this course.
                        </li>
                    </ol>
                    <hr>
                    {{-- <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 border-b-4 inline-block">Course Description</h3> --}}
                    <h3 class="text-white font-bold" style="font-size: 20px;">
                        {{ $course->name }}
                        <span class="text-sm opacity-80 ml-2">v{{ $course->version }}</span>
                    </h3>
                    <p class="leading-relaxed text-lg">
                        {{ $course->description }}
                    </p>
                </div>

                {{-- Start Learning --}}
                @php
                $firstLesson = optional(
                optional($course->modules->first())->lessons->first()
                );
                @endphp

                @if($firstLesson)
                <div class="lesson-nav pt-6">
                    <a href="{{ route('learn.lesson', [$course->slug, $firstLesson->slug]) }}"
                        class="inline-flex items-center px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg">
                        Start Learning →
                    </a>
                </div>
                @endif

            </div>
        </div>

    </div>

    <!-- Table of Contents -->
    <div class="lg:col-span-1">
        <div class="toc-panel border border-gray-200 dark:border-zinc-700 p-4 rounded-lg">
            <h3 class="text-gray-900 dark:text-white font-semibold mb-4">
                Course Modules
            </h3>

            <ul class="space-y-2">
                @foreach($course->modules as $module)
                <li class="text-sm text-gray-700 dark:text-gray-300">
                    <div class="font-semibold">
                        {{ $module->title }}
                    </div>

                    <ul class="ml-4 mt-1 space-y-1">
                        @foreach($module->lessons as $lesson)
                        <li class="text-xs opacity-80">
                            • {{ $lesson->title }}
                        </li>
                        @endforeach
                    </ul>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

</div>