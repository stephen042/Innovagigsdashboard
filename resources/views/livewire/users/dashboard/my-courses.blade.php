<div class="px-2 rounded-xl shadow-md mt-5">
    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
        My Courses
    </h3>

    <div class="courses-grid grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($courses as $course)
        <div
            class="courses-card shadow-lg border border-gray-200 dark:border-zinc-700 p-4 rounded-xl flex flex-col justify-between">
            <span
                class="badge {{ $course['status'] == 'completed' ? 'green' : ($course['status'] == 'in_progress' ? 'blue' : 'red') }}">
                {{ ucfirst(str_replace('_', ' ', $course['status'])) }}
            </span>
            <h3 class="mt-2 font-semibold text-gray-900 dark:text-white">{{ $course['name'] }}</h3>
            <p class="text-gray-600 dark:text-zinc-400 mt-1">{{ Str::limit($course['description'], 80) }}</p>

            <div class="progress-wrapper mt-3 w-full bg-gray-200 dark:bg-zinc-700 h-2 rounded-full">
                <div class="progress-bar h-full rounded-full" style="width: {{ $course['progress'] }}%; background-color:
                            {{ $course['status'] == 'completed' ? '#16a34a' : ($course['status'] == 'in_progress' ? '#2563eb' : '#dc2626') }};
                    ">
                </div>
            </div>
            @if($course['status'] == 'completed')
                <a href="mailto:{{ auth()->user()->email }}?subject=Request%20Certificate%20for%20{{ $course['name'] }}" class="btn mt-3 green">
                    Request Certificate
                </a>
            @else
                <a href="{{ route('my-course', [$course['slug']]) }}" class="btn mt-3 blue">
                    Continue Learning
                </a>
            @endif
        </div>
        @endforeach
    </div>

</div>