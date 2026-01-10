<?php

namespace App\Livewire\Users\Dashboard;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class MyCourses extends Component
{
    public $courses = [];

    public function mount()
    {
        $user = User::find(Auth::id());

        $this->courses = $user->enrollments()
            ->with('course')
            ->orderBy('purchased_at', 'desc')
            ->take(8)
            ->get()
            ->map(function ($enrollment) {
                $course = $enrollment->course;
                return [
                    'name' => $course->name,
                    'description' => $course->description,
                    'progress' => $enrollment->progress_percent,
                    'slug' => $course->slug,
                    'status' => $enrollment->progress_percent == 100 ? 'completed' :
                               ($enrollment->progress_percent > 0 ? 'in_progress' : 'not_started'),
                ];
            });
    }

    public function render()
    {
        return view('livewire.users.dashboard.my-courses');
    }
}
