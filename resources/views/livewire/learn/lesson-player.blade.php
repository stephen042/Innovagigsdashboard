<div class="">

    <style>
        .nav-bar {
            padding: 12px 16px;
        }

        /* Default Desktop Styles */
        .nav-btn {
            padding: 10px 20px;
            font-size: 14px;
        }

        .btn-icon {
            display: none;
        }

        /* Hide single arrows on desktop */
        .course-title {
            font-size: 16px;
        }

        .module-title {
            font-size: 14px;
        }

        .quiz-container {
            max-width: 100%;
            max-height: 80vh;
            overflow-y: auto;
            overflow-x: hidden;
            /* margin: 0 auto; */
        }

        /* Mobile Styles (Screens smaller than 640px) */
        @media screen and (max-width: 640px) {
            .nav-bar {
                padding: 8px 12px;
                font-size: 10px;
            }

            .nav-btn {
                padding: 2px 12px;
                /* Smaller padding */
                min-width: 44px;
                /* Circular feel for icon-only */
            }

            /* Swap text for icons to save space */
            .btn-text {
                display: none;
            }

            .btn-icon {
                display: inline-block;
                font-size: 18px;
                font-weight: bold;
            }

            /* Shrink the center text so it doesn't wrap awkwardly */
            .course-title {
                font-size: 11px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .module-title {
                font-size: 12px;
                display: -webkit-box;
                -webkit-line-clamp: 1;
                /* Limit to 1 line */
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .quiz-container {
                max-width: 100%;
                max-height: 60vh;
                overflow-y: auto;
                overflow-x: hidden;
                /* margin: 0 auto; */
            }
        }
    </style>
    {{-- MAIN LEARNING AREA --}}
    <div class="lg:col-span-3 space-y-6">
        {{-- TOP NAV BAR --}}
        <div
            class="nav-bar flex items-center justify-between border rounded-xl bg-white/80 sticky top-4 z-50 shadow-sm">
            <div style="min-width: 80px">
                @if($previousLesson)
                <a href="{{ route('learn.lesson', [$course->slug, $previousLesson->slug]) }}"
                    class="nav-btn inline-flex items-center px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg"
                    style="font-size: 14px; font-weight: 500;">
                    <span class="btn-text">← Previous</span>
                    <span class="btn-icon">←</span>
                </a>
                @endif
            </div>

            <div style="text-align:center">
                <div style="font-size:15px; opacity:.7;">
                    {{ $course->name }}
                </div>
                <div style="font-size:12px; font-weight:600;">
                    {{ $lesson->module->title }}
                </div>
            </div>

            <div style="min-width: 80px; text-align:right">
                @if($nextLesson)
                <a href="{{ route('learn.lesson', [$course->slug, $nextLesson->slug]) }}"
                    class="nav-btn inline-flex items-center px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg"
                    style="font-size:14px; font-weight:500;">
                    <span class="btn-text">Next →</span>
                    <span class="btn-icon">→</span>
                </a>
                @endif
            </div>
        </div>
        {{-- CONTENT PANEL --}}
        <div class="space-y-6">

            {{-- VIDEO PLAYER --}}
            @if($lesson->content_type === 'video')
            <div class="video-container">
                @if($lesson->video_type === 'youtube' || $lesson->video_type === 'vimeo')
                {!! $lesson->video_source !!} {{-- Full iframe --}}
                @elseif($lesson->video_type === 'file')
                <video playsinline controls preload="metadata">
                    <source src="{{ $lesson->video_source }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                @endif
            </div>

            <style>
                /* Container to maintain 16:9 ratio */
                .video-container {
                    position: relative;
                    width: 100%;
                    padding-top: 56.25%;
                    /* 16:9 */
                    overflow: hidden;
                    border-radius: 1rem;
                    background: #000;
                }

                /* Iframe and video fill container */
                .video-container iframe,
                .video-container video {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    /* Ensures file video scales nicely */
                    border: 0;
                }

                /* Media queries for larger screens */
                @media (min-width: 1024px) {
                    .video-container {
                        max-width: 900px;
                        /* Max width on laptop/desktop */
                        margin: 0 auto;
                        /* Center it */
                    }
                }

                /* Optional: smaller padding-top for smaller screens */
                @media (max-width: 640px) {
                    .video-container {
                        padding-top: 56.25%;
                        /* Keep 16:9 for mobile */
                    }
                }
            </style>
            @endif

        </div>


        {{-- LESSON DETAILS --}}
        <div class=" rounded-xl overflow-hidden" style="box-shadow: 0 10px 25px rgba(0,0,0,.06);">

            <div style="padding: 28px 12px;">
                <h1 style="font-size:24px;font-weight:600;margin-bottom:16px;">
                    {{ $lesson->title }}
                </h1>

                {{-- CONTENT BLOCKS --}}
                @if(is_array($lesson->content))
                <div style="display:flex;flex-direction:column;gap:20px;">
                    @foreach($lesson->content as $block)
                    @includeIf(
                    'users.lessons.blocks.' . $block['type'],
                    ['data' => $block['data']]
                    )
                    @endforeach
                </div>
                @endif

            </div>
            <div class=" rounded-xl" style="box-shadow: 0 10px 25px rgba(0,0,0,.06);">
                {{-- FILE ATTACHMENTS --}}
                @if(!empty($lesson->attachments))
                @include('users.lessons.blocks.file', ['data' => $lesson->attachments])
                @endif
            </div>
        </div>

        <br>

        {{-- QUIZ --}}
        @if($quiz)
        <h2 class="text-2xl font-semibold mt-5 dark:text-white"> Lesson Quiz</h2>
        <div class="quiz-container border rounded-xl p-6 space-y-6">

            <div class="rounded-2xl "
                style="position: relative; padding: 24px; background: rgba(255,255,255,0.02); backdrop-filter: blur(8px); margin-bottom: 30px;">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    {{-- Left Side: Titles --}}
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight dark:text-white"
                            style="margin: 0; line-height: 1.2;">
                            Quiz: {{ $quiz->title }}
                        </h2>
                        <div class=" items-center gap-x-4 gap-y-1 mt-2">
                            <p class="text-sm font-medium dark:text-gray-400" style="margin: 0; opacity: 0.8;">
                                <span style="color: #3b82f6;">●</span> Passing Score: <span class="dark:text-white">{{
                                    $quiz->passing_score }}%</span>
                            </p>
                            <p class="text-sm font-medium dark:text-gray-400" style="margin: 0; opacity: 0.8;">
                                <span style="color: #6366f1;">●</span> Attempts Used: <span class="dark:text-white">{{
                                    $attemptNumber - 1 }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- Right Side: Status Badges --}}
                    <div class="flex flex-col items-end gap-2">
                        @if($quizSubmitted && $quizPassed)
                        <span class="inline-flex items-center px-3 py-1 rounded-full font-bold uppercase tracking-wider"
                            style="background-color: rgb(142, 244, 142); color: rgb(22, 101, 22);">
                            ✔ Successfully Passed
                        </span>
                        @else
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-lg font-bold uppercase tracking-wider"
                            style="background-color: rgb(215, 228, 255); color: rgb(27, 75, 153);">
                            ✎ Quiz in Progress
                        </span>
                        @endif
                    </div>
                </div>

                {{-- @if($showCorrectAnswers && !$quizPassed) --}}
                <div
                    class="mt-4 p-3 rounded-lg bg-orange-50 dark:bg-orange-900/20 border border-orange-100 dark:border-orange-800/50">
                    <p class="text-sm text-orange-600 dark:text-orange-400 font-medium"
                        style="margin: 0; display: flex; align-items: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        Correct answers are now revealed to help you improve after several attempts on your own.
                    </p>
                </div>
                {{-- @endif --}}

                <hr style="margin-top: 20px; border: 0; border-top: 1px solid rgba(0,0,0,0.1); opacity: 0.1;"
                    class="dark:border-gray-700">
            </div>

            {{-- QUESTIONS --}}
            @foreach($quiz->questions as $question)
            <div class="space-y-3">
                <p class="font-medium">
                    {{ $loop->iteration }}. {{ $question->text }}
                </p>
                <div class="space-y-2">

                    @foreach($question->answers as $answer)

                    @php
                    $selected = ($responses[$question->id] ?? null) == $answer->id;
                    $isCorrect = $answer->is_correct;

                    $bg = '';

                    if ($quizSubmitted && $selected && $isCorrect) {
                    $bg = 'bg-green-100 text-green-700';
                    } elseif ($quizSubmitted && $selected && !$isCorrect) {
                    $bg = 'bg-red-100 text-red-700';
                    } elseif ($quizSubmitted && $showCorrectAnswers && $isCorrect) {
                    $bg = 'bg-green-50 border border-green-400';
                    }
                    @endphp

                    <label class="flex items-center gap-3 p-2 rounded-lg cursor-pointer {{ $bg }}">
                        <input type="radio" wire:model="responses.{{ $question->id }}" value="{{ $answer->id }}"
                            @disabled($quizSubmitted)>
                        <span>{{ $answer->text }}</span>
                    </label>
                    @endforeach

                    {{-- ✅ SHOW CORRECT ANSWER ONCE --}}
                    @if($quizSubmitted && !$quizPassed && $showCorrectAnswers)
                    <div class="mt-2 flex items-center gap-2 text-sm" style="color:rgb(32, 168, 32) ;">
                        <span class="text-lg">✅</span>
                        <span>
                            <strong>Correct answer:</strong>
                            {{ $question->answers->firstWhere('is_correct', true)?->text }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach

            {{-- RESULT --}}
            @if($quizSubmitted)
            <div class="border-t pt-4 space-y-2">
                <p class="font-semibold">
                    Score: {{ $quizScore }}%
                </p>

                @if($quizPassed)
                <p class="font-medium text-green-600">
                    ✔ Quiz passed — you may proceed to the next lesson!
                </p>
                @else
                <p class="font-medium text-red-600 flex items-center">
                    ✖ Quiz failed — please retry
                    <button type="button" wire:click="resetQuiz"
                        class="ml-4 px-2 py-1 mx-2 text-sm font-medium text-white bg-red-500 rounded-lg">
                        Retry
                    </button>
                </p>
                @endif
            </div>
            @else
            <button wire:click="submitQuiz"
                class="inline-flex items-center px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg">
                Submit Quiz
            </button>
            @endif

        </div>
        @endif


        {{-- ACTIONS --}}
        <div class="flex items-center justify-between" style="
                padding: 10px 2px;
            ">
            <a href="{{ route('my-course', $course->slug) }}" style="font-size:14px; font-weight:500;">
                ← Course Table of Contents
            </a>

            {{-- @if($quizAlreadyPassed) --}}
            <div style="min-width: 80px; text-align:right">
                @if($nextLesson)
                <a href="{{ route('learn.lesson', [$course->slug, $nextLesson->slug]) }}"
                    class="nav-btn inline-flex items-center px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg"
                    style="font-size:14px; font-weight:500;">
                    <span class="btn-text">Next →</span>
                    <span class="btn-icon">→</span>
                </a>
                @endif
            </div>
            {{-- @else
            <button wire:click="markCompleted"
                class="inline-flex items-center px-6 py-3 bg-purple-500 hover:bg-purple-600 text-white font-medium rounded-lg"
                style="
                    padding: 8px 12px;
                    border-radius: 10px;
                    font-weight: 600;
                    transition: transform .15s ease;
                " onmouseover="this.style.transform='translateY(-1px)'"
                onmouseout="this.style.transform='translateY(0)'">

                Mark Complete →
            </button>
            @endif --}}
        </div>

    </div>

    {{-- JS for code highlighting --}}
    <script>
        document.addEventListener('livewire:navigated', () => {
            if (window.Prism) {
                Prism.highlightAll();
            }
        });
    </script>


</div>