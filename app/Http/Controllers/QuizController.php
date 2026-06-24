<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    // ── Teacher helpers ───────────────────────────────────────────────────────

    private function authorizeTeacher(?Quiz $quiz = null): void
    {
        /** @var User $user */
        $user = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);
        if ($quiz) {
            abort_unless($quiz->created_by === $user->id || $isAdmin, 403);
        } else {
            abort_unless($user->isTeacher() || $isAdmin, 403);
        }
    }

    private function courseOptions(): \Illuminate\Database\Eloquent\Collection
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->hasRole([User::SUPER_ADMIN, User::ADMIN])) {
            return Course::orderBy('title')->get(['id', 'title']);
        }
        return $user->taughtCourses()->orderBy('title')->get(['id', 'title']);
    }

    private function quizRules(): array
    {
        return [
            'type'              => 'required|in:ujian_harian,uts',
            'title'             => 'required|string|max:200',
            'description'       => 'nullable|string',
            'course_id'         => 'nullable|exists:courses,id',
            'duration_minutes'  => 'required|integer|min:1|max:480',
            'max_attempts'      => 'required|integer|min:1|max:10',
            'passing_score'     => 'required|numeric|min:0|max:100',
            'shuffle_questions' => 'nullable|boolean',
            'shuffle_options'   => 'nullable|boolean',
            'show_result'       => 'nullable|boolean',
            'start_at'          => 'nullable|date',
            'end_at'            => 'nullable|date|after_or_equal:start_at',
            'is_published'      => 'nullable|boolean',
        ];
    }

    /** Teacher: daftar semua ujian yang dibuat */
    public function manage(Request $request)
    {
        $this->authorizeTeacher();
        /** @var User $user */
        $user  = Auth::user();
        $type  = $request->get('type', 'ujian_harian');
        if (!array_key_exists($type, Quiz::$types)) $type = 'ujian_harian';

        $query = Quiz::withCount('questions')
            ->with('course')
            ->where('type', $type);

        if (!$user->hasRole([User::SUPER_ADMIN, User::ADMIN])) {
            $query->where('created_by', $user->id);
        }

        $quizzes = $query->latest()->paginate(20)->withQueryString();
        return view('quizzes.manage', compact('quizzes', 'type'));
    }

    /** Teacher: form buat ujian baru */
    public function create()
    {
        $this->authorizeTeacher();
        $courses = $this->courseOptions();
        return view('quizzes.form', compact('courses'));
    }

    /** Teacher: simpan ujian baru */
    public function store(Request $request)
    {
        $this->authorizeTeacher();
        $data = $request->validate($this->quizRules());
        $data['created_by']      = Auth::id();
        $data['shuffle_questions'] = $request->boolean('shuffle_questions');
        $data['shuffle_options']   = $request->boolean('shuffle_options');
        $data['show_result']       = $request->boolean('show_result');
        $data['is_published']      = $request->boolean('is_published');

        $quiz = Quiz::create($data);
        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('status', 'Ujian berhasil dibuat. Silakan tambahkan soal.');
    }

    /** Teacher: form edit ujian */
    public function edit(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);
        $courses = $this->courseOptions();
        return view('quizzes.form', compact('quiz', 'courses'));
    }

    /** Teacher: simpan perubahan ujian */
    public function update(Request $request, Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);
        $data = $request->validate($this->quizRules());
        $data['shuffle_questions'] = $request->boolean('shuffle_questions');
        $data['shuffle_options']   = $request->boolean('shuffle_options');
        $data['show_result']       = $request->boolean('show_result');
        $data['is_published']      = $request->boolean('is_published');

        $quiz->update($data);
        return redirect()->route('quizzes.manage', ['type' => $quiz->type])
            ->with('status', 'Ujian berhasil diperbarui.');
    }

    /** Teacher: hapus ujian */
    public function destroy(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);
        $quiz->questions()->detach();
        $quiz->delete();
        return redirect()->route('quizzes.manage', ['type' => $quiz->type])
            ->with('status', 'Ujian dihapus.');
    }

    /** Teacher: toggle publish */
    public function togglePublish(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);
        $quiz->update(['is_published' => !$quiz->is_published]);
        $label = $quiz->is_published ? 'dipublikasikan' : 'dijadikan draft';
        return back()->with('status', "Ujian berhasil {$label}.");
    }

    // ── Student-facing ────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $type = $request->get('type', 'ujian_harian');
        if (! array_key_exists($type, Quiz::$types)) $type = 'ujian_harian';

        $quizzes = Quiz::with('course')
            ->withCount('questions')
            ->where('type', $type)
            ->where('is_published', true)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('quizzes.index', compact('quizzes', 'type'));
    }

    public function show(Quiz $quiz)
    {
        $quiz->load('questions.options', 'course');
        $attempts = $quiz->attempts()->where('user_id', auth()->id())->get();
        return view('quizzes.show', compact('quiz', 'attempts'));
    }

    /** Mulai / lanjutkan attempt (auto-resume) */
    public function start(Quiz $quiz)
    {
        $existing = $quiz->attempts()
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')->first();

        if (! $existing) {
            $count = $quiz->attempts()->where('user_id', auth()->id())->count();
            abort_if($count >= $quiz->max_attempts, 403, 'Batas percobaan tercapai.');

            $existing = QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'user_id' => auth()->id(),
                'attempt_number' => $count + 1,
                'status' => 'in_progress',
                'started_at' => now(),
            ]);
        }

        $questions = $quiz->questions()->with('options')->get();
        if ($quiz->shuffle_questions) $questions = $questions->shuffle();

        return view('quizzes.take', compact('quiz', 'existing', 'questions'));
    }

    /** Auto-save jawaban (AJAX) — mendukung anti-refresh */
    public function autosave(Request $request, QuizAttempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id(), 403);
        $attempt->update(['autosave' => $request->input('answers', [])]);
        return response()->json(['saved' => true, 'at' => now()->toTimeString()]);
    }

    /** Submit & auto-grade soal objektif */
    public function submit(Request $request, QuizAttempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id(), 403);
        abort_if(! $attempt->quiz, 404);
        $answers = $request->input('answers', $attempt->autosave ?? []);

        $quiz = $attempt->quiz->load('questions.options');
        $total = 0; $earned = 0;

        foreach ($quiz->questions as $q) {
            $weight = (float) ($q->pivot->score ?? $q->score);
            $total += $weight;
            $given = $answers[$q->id] ?? null;

            $isCorrect = null; $score = 0;
            if (in_array($q->type, ['single', 'true_false'])) {
                $correct = $q->options->firstWhere('is_correct', true);
                $isCorrect = $correct && (int) $given === (int) $correct->id;
                $score = $isCorrect ? $weight : 0;
            } elseif ($q->type === 'multiple') {
                $correctIds = $q->options->where('is_correct', true)->pluck('id')->sort()->values()->all();
                $givenIds = collect((array) $given)->map(fn ($v) => (int) $v)->sort()->values()->all();
                $isCorrect = $correctIds === $givenIds;
                $score = $isCorrect ? $weight : 0;
            }
            // essay/matching/drag_drop/hots => dinilai manual (score null)

            $attempt->answers()->updateOrCreate(
                ['question_id' => $q->id],
                ['selected_options' => is_array($given) ? $given : [$given], 'answer_text' => is_string($given) ? $given : null, 'score' => $score, 'is_correct' => $isCorrect]
            );
            $earned += $score;
        }

        $final = $total > 0 ? round($earned / $total * 100, 2) : 0;
        $attempt->update(['status' => 'submitted', 'score' => $final, 'submitted_at' => now()]);

        return redirect()->route('quizzes.result', $attempt)
            ->with('status', "Ujian selesai. Nilai sementara: {$final}");
    }

    /** Halaman hasil & review jawaban */
    public function result(QuizAttempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id(), 403);
        abort_unless(in_array($attempt->status, ['submitted', 'graded']), 404);
        abort_if(! $attempt->quiz, 404);

        $quiz = $attempt->quiz->load('questions.options');

        $answers = $attempt->answers()
            ->with('question.options')
            ->get()
            ->keyBy('question_id');

        $showAnswers = $quiz->show_result;

        return view('quizzes.result', compact('attempt', 'quiz', 'answers', 'showAnswers'));
    }

    /** Teacher: lihat semua attempt untuk 1 quiz */
    public function attempts(Quiz $quiz)
    {
        $this->authorizeTeacher($quiz);

        $attempts = QuizAttempt::with('user')
            ->where('quiz_id', $quiz->id)
            ->whereIn('status', ['submitted', 'graded'])
            ->orderByDesc('submitted_at')
            ->paginate(30);

        return view('quizzes.attempts', compact('quiz', 'attempts'));
    }

    /** Teacher: form penilaian essay */
    public function showGrade(QuizAttempt $attempt)
    {
        abort_if(! $attempt->quiz, 404);
        $this->authorizeTeacher($attempt->quiz);
        $quiz    = $attempt->quiz->load('questions');
        $answers = $attempt->answers()->with('question.options')->get();
        return view('quizzes.grade', compact('attempt', 'quiz', 'answers'));
    }

    /** Teacher: simpan nilai essay attempt */
    public function gradeAttempt(Request $request, QuizAttempt $attempt)
    {
        abort_if(! $attempt->quiz, 404);
        $this->authorizeTeacher($attempt->quiz);

        $data = $request->validate([
            'scores'   => 'required|array',
            'scores.*' => 'nullable|numeric|min:0',
        ]);

        $total = 0; $earned = 0;
        $quiz  = $attempt->quiz->load('questions');

        // Build weight map from quiz's BelongsToMany (the only relation that has pivot->score)
        $weightMap = $quiz->questions->mapWithKeys(
            fn ($q) => [$q->id => (float) ($q->pivot->score ?? $q->score ?? 1)]
        );

        foreach ($attempt->answers()->with('question')->get() as $ans) {
            $weight   = $weightMap[$ans->question_id] ?? (float) ($ans->question->score ?? 1);
            $total   += $weight;
            $newScore = isset($data['scores'][$ans->id])
                ? min((float) $data['scores'][$ans->id], $weight)
                : (float) ($ans->score ?? 0);
            $ans->update(['score' => $newScore, 'is_correct' => $newScore >= $weight]);
            $earned  += $newScore;
        }

        $final = $total > 0 ? round($earned / $total * 100, 2) : 0;
        $attempt->update(['status' => 'graded', 'score' => $final]);

        return back()->with('status', "Penilaian disimpan. Nilai akhir: {$final}");
    }
}
