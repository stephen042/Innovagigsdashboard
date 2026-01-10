<?php

namespace App\Livewire\Users\Courses;

use Livewire\Component;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class Show extends Component
{
    public $courses = [];

    public function mount()
    {
        $this->loadCourses();
    }

    public function loadCourses()
    {
        $user = Auth::user();

        // Fetch last 10 enrolled courses with progress
        $this->courses = Enrollment::with('course')
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($enrollment) {
                return [
                    'id' => $enrollment->course->id,
                    'title' => $enrollment->course->name,
                    'slug' => $enrollment->course->slug,
                    'description' => $enrollment->course->description,
                    'thumbnail' => $enrollment->course->thumbnail,
                    'category' => $enrollment->course->meta['category'] ?? 'General',
                    'version' => $enrollment->course->version ?? '1.0',
                    'progress' => $enrollment->progress_percent ?? 0,
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.users.courses.show');
    }
}
