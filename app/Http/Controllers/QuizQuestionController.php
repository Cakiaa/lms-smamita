<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizQuestionController extends Controller
{
    private function authorizeQuiz(Quiz $quiz): void
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless(
            $quiz->created_by === $user->id || $user->hasRole([User::SUPER_ADMIN, User::ADMIN]),
            403
        );
    }

    public function index(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);
        $questions = $quiz->questions()->with('options')->orderByPivot('order')->get();
        return view('quizzes.questions.index', compact('quiz', 'questions'));
    }

    public function create(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);
        return view('quizzes.questions.form', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $data = $request->validate([
            'type'        => 'required|in:single,multiple,true_false,essay',
            'content'     => 'required|string',
            'difficulty'  => 'required|in:easy,medium,hard',
            'score'       => 'required|numeric|min:0.5|max:100',
            'answer_key'  => 'nullable|string',
            'options'     => 'array',
            'options.*.content'    => 'required_unless:type,essay|string',
            'options.*.is_correct' => 'nullable',
        ]);

        DB::transaction(function () use ($data, $quiz, $request) {
            $question = Question::create([
                'type'       => $data['type'],
                'content'    => $data['content'],
                'difficulty' => $data['difficulty'],
                'score'      => $data['score'],
                'answer_key' => $data['answer_key'] ?? null,
            ]);

            $this->syncOptions($question, $data['type'], $request->input('options', []));

            $nextOrder = $quiz->questions()->max('quiz_question.order') + 1;
            $quiz->questions()->attach($question->id, [
                'order' => $nextOrder,
                'score' => $data['score'],
            ]);
        });

        if (request()->input('_continue')) {
            return redirect()->route('quizzes.questions.create', $quiz)
                ->with('status', 'Soal berhasil ditambahkan. Tambahkan soal berikutnya.');
        }
        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('status', 'Soal berhasil ditambahkan.');
    }

    public function edit(Quiz $quiz, Question $question)
    {
        $this->authorizeQuiz($quiz);
        $question->load('options');
        return view('quizzes.questions.form', compact('quiz', 'question'));
    }

    public function update(Request $request, Quiz $quiz, Question $question)
    {
        $this->authorizeQuiz($quiz);

        $data = $request->validate([
            'type'        => 'required|in:single,multiple,true_false,essay',
            'content'     => 'required|string',
            'difficulty'  => 'required|in:easy,medium,hard',
            'score'       => 'required|numeric|min:0.5|max:100',
            'answer_key'  => 'nullable|string',
            'options'     => 'array',
            'options.*.content'    => 'required_unless:type,essay|string',
            'options.*.is_correct' => 'nullable',
        ]);

        DB::transaction(function () use ($data, $quiz, $question, $request) {
            $question->update([
                'type'       => $data['type'],
                'content'    => $data['content'],
                'difficulty' => $data['difficulty'],
                'score'      => $data['score'],
                'answer_key' => $data['answer_key'] ?? null,
            ]);

            $question->options()->delete();
            $this->syncOptions($question, $data['type'], $request->input('options', []));

            $quiz->questions()->updateExistingPivot($question->id, ['score' => $data['score']]);
        });

        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('status', 'Soal berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz, Question $question)
    {
        $this->authorizeQuiz($quiz);
        $quiz->questions()->detach($question->id);
        // Hapus question jika tidak dipakai di kuis lain
        if ($question->quizzes()->count() === 0) {
            $question->options()->delete();
            $question->delete();
        }
        return back()->with('status', 'Soal dihapus.');
    }

    public function reorder(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);
        $request->validate(['order' => 'required|array', 'order.*' => 'integer']);
        foreach ($request->order as $pos => $questionId) {
            $quiz->questions()->updateExistingPivot($questionId, ['order' => $pos + 1]);
        }
        return response()->json(['ok' => true]);
    }

    private function syncOptions(Question $question, string $type, array $rawOptions): void
    {
        if ($type === 'essay') return;

        if ($type === 'true_false') {
            $correctIndex = (int) ($rawOptions[0]['is_correct'] ?? 0);
            $pairs = [['content' => 'Benar', 'correct' => $correctIndex === 0],
                      ['content' => 'Salah', 'correct' => $correctIndex === 1]];
            foreach ($pairs as $i => $pair) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'content'     => $pair['content'],
                    'is_correct'  => $pair['correct'],
                    'order'       => $i,
                ]);
            }
            return;
        }

        foreach ($rawOptions as $i => $opt) {
            if (empty(trim($opt['content'] ?? ''))) continue;
            QuestionOption::create([
                'question_id' => $question->id,
                'content'     => $opt['content'],
                'is_correct'  => isset($opt['is_correct']) && $opt['is_correct'],
                'order'       => $i,
            ]);
        }
    }
}
