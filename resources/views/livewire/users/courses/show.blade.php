<div class="container mx-auto px-4 py-8">

    <div>
        <h1 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
            My Courses
        </h1>
    </div>
    <br

    @if(empty($courses))
        <p class="text-gray-600 dark:text-zinc-400">
            You are not enrolled in any courses yet.
        </p>
    @else
        <div class="courses-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            @foreach($courses as $course)
            <div class="course-card border border-gray-200 dark:border-zinc-700 rounded-xl overflow-hidden shadow-md flex flex-col">

                <!-- Thumbnail -->
                <div class="course-thumb h-36 w-full overflow-hidden">
                    <img src="{{ $course['thumbnail'] ?? 'https://picsum.photos/600/400?random=7' }}" 
                         alt="{{ $course['title'] }}" 
                         class="w-full h-full object-cover">
                </div>

                <!-- Content -->
                <div class="course-content p-4 flex flex-col flex-1">

                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 mb-2">
                        {{ $course['category'] }}
                    </span>

                    <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-2">
                        {{ $course['title'] }}
                    </h2>

                    <p class="text-sm text-gray-600 dark:text-zinc-400 mb-4">
                        {{ \Illuminate\Support\Str::limit($course['description'], 90) }}
                    </p>

                    <!-- Footer -->
                    <div class="course-footer mt-auto">
                        <p class="text-xs text-gray-600 dark:text-zinc-400 mb-2">
                           <i>Version: {{ $course['version'] }}</i> 
                        </p>

                        <a href="{{ route('my-course', ['slug' => $course['slug']]) }}" 
                           class="inline-flex items-center justify-center w-full text-sm font-medium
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
