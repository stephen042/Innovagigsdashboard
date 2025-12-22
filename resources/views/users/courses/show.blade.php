<x-layouts.app :title="__('My Courses')">
    <style>
        /* Courses grid */
        .courses-grid {
            display: grid;
            gap: 1.5rem;
            justify-content: space-around;
        }

        /* Responsive columns */
        @media (min-width: 1280px) {
            .courses-grid {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }

        @media (min-width: 768px) and (max-width: 1279px) {
            .courses-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            .courses-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Course card */
        .course-card {
            border-radius: 1.25rem;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        /* Thumbnail */
        .course-thumb {
            height: 110px;
            /* smaller = modern */
            overflow: hidden;
            flex-shrink: 0;
        }

        .course-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* IMPORTANT */
            transition: transform 0.5s ease;
        }

        .course-card:hover .course-thumb img {
            transform: scale(1.08);
        }

        /* Content spacing */
        .course-content {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .course-footer {
            margin-top: auto;
        }
    </style>

    @php
    $courses = collect([
    (object) [
    'id' => 1,
    'slug' => 'introduction-to-web-development',
    'title' => 'Introduction to Web Development',
    'description' => 'Learn the basics of web development including HTML, CSS, and JavaScript.',
    'category' => 'Web Development',
    'creator' => 'John Doe'
    ],
    (object) [
    'id' => 2,
    'slug' => 'advanced-javascript',
    'title' => 'Advanced JavaScript',
    'description' => 'Deep dive into advanced JavaScript concepts and frameworks.',
    'category' => 'Programming',
    'creator' => 'Sarah Williams'
    ],
    (object) [
    'id' => 3,
    'slug' => 'ui-ux-design-fundamentals',
    'title' => 'UI/UX Design Fundamentals',
    'description' => 'Understand the principles of user interface and user experience design.',
    'category' => 'Design',
    'creator' => 'Michael Brown'
    ],
    (object) [
    'id' => 4,
    'slug' => 'data-science-with-python',
    'title' => 'Data Science with Python',
    'description' => 'Explore data analysis and visualization using Python libraries.',
    'category' => 'Data Science',
    'creator' => 'Emily Johnson'
    ],
    ]);
    @endphp

    <div class="container mx-auto px-4 py-8">

        <div>
            <h1 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                My Courses
            </h1>
        </div>
        <hr style="margin: 20px 10px">

        @if($courses->isEmpty())
        <p class="text-gray-600 dark:text-zinc-400">
            You are not enrolled in any courses yet.
        </p>
        @else

        <div class="courses-grid">

            @foreach($courses as $course)
            <div class="course-card border border-gray-200 dark:border-zinc-700">

                <!-- Thumbnail -->
                <div class="course-thumb">
                    <img src="https://picsum.photos/600/400?random={{ $course->id }}" alt="{{ $course->title }}">
                </div>

                <!-- Content -->
                <div class="course-content">

                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 mb-3">
                        {{ $course->category }}
                    </span>

                    <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-2">
                        {{ $course->title }}
                    </h2>

                    <p class="text-sm text-gray-600 dark:text-zinc-400 mb-4">
                        {{ Str::limit($course->description, 90) }}
                    </p>

                    <div class="course-footer">
                        {{-- we removed "created by" because we want to handel the lessons our selves --}}
                        <p class="text-xs text-gray-600 dark:text-zinc-300 mb-3" style="margin: 5px 0px; font-style: italic;">
                            <span class="ml-1 text-gray-500 dark:text-zinc-400">v1.0</span>
                        </p>

                        <a href="{{ route('my-course', ['slug' => $course->slug]) }}" target="_blank" class="inline-flex items-center justify-center w-full
                                  text-sm font-medium
                                  text-blue-600 dark:text-blue-400
                                  border border-blue-500/30
                                  rounded-lg px-4 py-2
                                  transition hover:opacity-80">
                            Continue Learning →
                        </a>
                    </div>

                </div>
            </div>
            @endforeach

        </div>
        @endif
    </div>

</x-layouts.app>