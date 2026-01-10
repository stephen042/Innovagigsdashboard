<?php

namespace App\Livewire\Learn;

use App\Models\Quiz;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use Livewire\Component;
use App\Models\LessonProgress;
use Illuminate\Support\Facades\Auth;


class LessonPlayer extends Component
{
    public Course $course;
    public Lesson $lesson;

    public $previousLesson;
    public $nextLesson;

    public $modules;
    public array $completedLessonIds = [];

    // 🔹 Quiz-related
    public ?Quiz $quiz = null;
    public array $responses = [];
    public bool $quizSubmitted = false;
    public bool $quizPassed = false;
    public int $quizScore = 0;

    public function mount(Course $course, Lesson $lesson)
    {
        $this->course = $course;
        $this->lesson = $lesson;

        if (is_string($this->lesson->content)) {
            $this->lesson->content = json_decode($this->lesson->content, true);
        }

        $this->authorizeAccess();
        $this->loadStructure();
        $this->resolvePrevNext();
        $this->trackOpen();
        $this->loadQuiz();
    }


    protected function authorizeAccess()
    {
        abort_unless(
            User::find(Auth::id())
                ->enrollments()
                ->where('course_id', $this->course->id)
                ->exists(),
            403
        );
    }

    protected function loadStructure()
    {
        $this->modules = $this->course->modules()
            ->with(['lessons' => fn($q) => $q->orderBy('order')])
            ->orderBy('order')
            ->get();

        $this->completedLessonIds = LessonProgress::where('user_id', Auth::id())
            ->whereIn(
                'lesson_id',
                $this->modules->pluck('lessons')->flatten()->pluck('id')
            )
            ->where('completed', true)
            ->pluck('lesson_id')
            ->toArray();
    }

    protected function resolvePrevNext()
    {
        $lessons = Lesson::whereHas(
            'module',
            fn($q) => $q->where('course_id', $this->course->id)
        )
            ->orderBy('module_id')
            ->orderBy('order')
            ->get()
            ->values();

        $index = $lessons->search(fn($l) => $l->id === $this->lesson->id);

        $this->previousLesson = $lessons[$index - 1] ?? null;
        $this->nextLesson     = $lessons[$index + 1] ?? null;
    }

    protected function trackOpen()
    {
        LessonProgress::updateOrCreate(
            [
                'user_id'   => Auth::id(),
                'lesson_id' => $this->lesson->id,
            ],
            [
                'last_opened_at' => now(),
            ]
        );
    }

    protected function loadQuiz()
    {
        $this->quiz = $this->lesson->quiz()
            ->with('questions.answers')
            ->first();
    }

    public function submitQuiz()
    {
        abort_unless($this->quiz, 403);

        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($this->quiz->questions as $question) {
            $totalPoints += $question->points;

            $answerId = $this->responses[$question->id] ?? null;
            if (!$answerId) continue;

            $answer = $question->answers->firstWhere('id', $answerId);

            if ($answer && $answer->is_correct) {
                $earnedPoints += $question->points;
            }
        }

        $this->quizScore = (int) round(($earnedPoints / max($totalPoints, 1)) * 100);
        $this->quizPassed = $this->quizScore >= $this->quiz->passing_score;
        $this->quizSubmitted = true;
    }

    public function markCompleted()
    {
        // 🔒 Guard: quiz must be passed if it exists
        if ($this->quiz && !$this->quizPassed) {
            return;
        }

        LessonProgress::updateOrCreate(
            [
                'user_id'   => Auth::id(),
                'lesson_id' => $this->lesson->id,
            ],
            [
                'completed'    => true,
                'completed_at' => now(),
            ]
        );

        return redirect()->route(
            'learn.lesson',
            [$this->course->slug, $this->nextLesson?->slug ?? $this->lesson->slug]
        );
    }

    public function resetQuiz()
    {
        $this->quizSubmitted = false;
        $this->quizPassed = false;
        $this->quizScore = 0;
        $this->responses = []; // Clear the selected answers

        // Re-load the quiz data
        $this->loadQuiz();
    }

    public function render()
    {
        return view('livewire.learn.lesson-player', [
            'title' => $this->lesson->title,
        ]);
    }
}
