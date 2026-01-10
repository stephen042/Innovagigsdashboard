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

            <div>
                <h2 class="text-xl font-semibold">
                    Quiz: {{ $quiz->title }}
                </h2>
                <p class="text-sm opacity-70">
                    Passing score: {{ $quiz->passing_score }}%
                </p>
                <br>
                @if($quizAlreadyPassed)
                <p class="text-green-600 font-medium">
                    ✔ You already passed this quiz
                </p>
                @endif

                {{-- @if($quizSubmitted) --}}
                <p class="text-sm opacity-70">
                    Attempts  - {{ $attemptNumber - 1 }}
                </p>
                {{-- @endif --}}
                <hr style="margin: 20px">
            </div>

            @foreach($quiz->questions as $question)
            <div class="space-y-3">
                <p class="font-medium">
                    {{ $loop->iteration }}. {{ $question->text }}
                </p>

                <div class="space-y-2">
                    @foreach($question->answers as $answer)
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" wire:model="responses.{{ $question->id }}" value="{{ $answer->id }}"
                            @disabled($quizSubmitted)>
                        <span>{{ $answer->text }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endforeach

            {{-- RESULT --}}
            @if($quizSubmitted)
            <div class="border-t pt-4 space-y-2">
                <p class="font-semibold">
                    Score: {{ $quizScore }}%
                </p>

                @if($quizAlreadyPassed)
                <p class="font-medium text-green-600">
                    ✔ Quiz passed — you may continue
                </p>
                @else
                <p class="font-medium text-red-600 flex items-center">
                    ✖ Quiz failed — please retry
                    <button type="button" wire:click="resetQuiz" wire:loading.attr="disabled" style="margin-left: 20px"
                        class="px-2 py-1 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg transition-colors">
                        <span wire:loading.remove wire:target="resetQuiz">Retry</span>
                        <span wire:loading wire:target="resetQuiz">Loading...</span>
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