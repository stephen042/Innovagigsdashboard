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
                            Important: Take your time with each LESSONS. This is a marathon, not a sprint.
                        </li>
                        <li class="text-sm text-blue-800 dark:text-blue-200">
                            Complete all lessons and practice the quizzes to get the most value from this course.
                        </li>
                    </ol>
                    <div
                        class="mt-4 p-3 rounded-lg bg-orange-50 dark:bg-orange-900/20 border border-orange-100 dark:border-orange-800/50">
                        <p class="text-xl text-orange-600 dark:text-orange-400 font-medium"
                            style="margin: 0; display: flex; align-items: center; gap: 8px;font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            Failure to attempt and pass lesson quizzes may result in restricted access to course
                            completion
                            certificates.
                            <br>
                            But lesson flow won't be blocked, you can still proceed to next lessons and come back to
                            take quizzes when you feel confident.
                        </p>
                    </div>
                    <hr>
                    {{-- <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 border-b-4 inline-block">
                        Course Description</h3> --}}
                    <h3 class="text-2xl font-bold" style="font-size: 20px;">
                        {{ $course->name }}
                        <span class="text-sm opacity-80 ml-2">v{{ $course->version }}</span>
                        -
                        <span class="text-lg ml-2">
                            {{ $lesson->meta['level'] ?? 'Beginner' }}
                        </span>
                    </h3>
                    <p class="leading-relaxed px-3" style="font-size: 16px">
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
                        @php
                        $completed = \App\Models\LessonProgress::where('lesson_id', $lesson->id)
                        ->where('user_id', auth()->id())
                        ->where('completed', true)
                        ->exists();
                        @endphp
                        <li class="text-xs opacity-80">
                            <a href="{{ route('learn.lesson', [$course->slug, $lesson->slug]) }}" target="_blank"
                                rel="noopener noreferrer">
                                @if($completed)
                                <span class="text-green-500 font-bold">✓</span>
                                @else
                                <span class="text-gray-400 font-bold">•</span>
                                @endif
                                {{ $lesson->title }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

</div>