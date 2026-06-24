<?php

namespace App\Http\Controllers;

use App\Imports\QuestionImport;
use App\Models\Course;
use App\Models\Question;
use App\Models\QuestionBank;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class BankSoalController extends Controller
{
    private function authorizeStaff(): void
    {
        $u = Auth::user();
        abort_unless($u->isTeacher() || $u->hasRole([User::SUPER_ADMIN, User::ADMIN]), 403);
    }

    private function authorizeOwner(QuestionBank $bank): void
    {
        $u       = Auth::user();
        $isAdmin = $u->hasRole([User::SUPER_ADMIN, User::ADMIN]);
        abort_unless($bank->owner_id === $u->id || $isAdmin, 403,
            'Anda tidak memiliki izin untuk mengelola bank soal ini.');
    }

    public static array $types = [
        'single'     => 'Pilihan Ganda (1 jawaban)',
        'multiple'   => 'Pilihan Ganda (banyak jawaban)',
        'true_false' => 'Benar / Salah',
        'essay'      => 'Uraian / Essay',
    ];

    public static array $difficulties = [
        'easy'   => 'Mudah',
        'medium' => 'Sedang',
        'hard'   => 'Sulit',
    ];

    /** Daftar bank soal milik guru / semua (admin) */
    public function index(Request $request)
    {
        $this->authorizeStaff();
        /** @var User $user */
        $user    = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);

        $banks = QuestionBank::withCount('questions')
            ->with('owner')
            ->when(!$isAdmin, fn ($q) => $q->where('owner_id', $user->id))
            ->when($request->filled('search'), fn ($q) =>
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('subject', 'like', '%'.$request->search.'%')
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('bank-soal.index', compact('banks', 'isAdmin'));
    }

    public function create()
    {
        $this->authorizeStaff();
        $courses = Course::orderBy('title')->get(['id', 'title']);
        return view('bank-soal.form', compact('courses'));
    }

    public function store(Request $request)
    {
        $this->authorizeStaff();
        $data = $request->validate([
            'name'      => 'required|string|max:150',
            'subject'   => 'nullable|string|max:100',
            'course_id' => 'nullable|exists:courses,id',
        ]);
        $data['owner_id'] = Auth::id();
        $bank = QuestionBank::create($data);

        return redirect()->route('bank-soal.show', $bank)
            ->with('status', 'Bank soal berhasil dibuat.');
    }

    public function show(Request $request, QuestionBank $bank)
    {
        $this->authorizeStaff();

        $questions = $bank->questions()
            ->with('options')
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('difficulty'), fn ($q) => $q->where('difficulty', $request->difficulty))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $types        = self::$types;
        $difficulties = self::$difficulties;

        /** @var User $user */
        $user    = Auth::user();
        $isAdmin = $user->hasRole([User::SUPER_ADMIN, User::ADMIN]);
        $canEdit = $bank->owner_id === $user->id || $isAdmin;

        // Daftar quiz milik user/admin untuk fitur attach
        $quizzes = Quiz::when(!$isAdmin, fn ($q) => $q->where('created_by', $user->id))
            ->orderByDesc('created_at')
            ->get(['id', 'title']);

        return view('bank-soal.show', compact('bank', 'questions', 'types', 'difficulties', 'canEdit', 'quizzes'));
    }

    public function edit(QuestionBank $bank)
    {
        $this->authorizeOwner($bank);
        $courses = Course::orderBy('title')->get(['id', 'title']);
        return view('bank-soal.form', compact('bank', 'courses'));
    }

    public function update(Request $request, QuestionBank $bank)
    {
        $this->authorizeOwner($bank);
        $data = $request->validate([
            'name'      => 'required|string|max:150',
            'subject'   => 'nullable|string|max:100',
            'course_id' => 'nullable|exists:courses,id',
        ]);
        $bank->update($data);
        return redirect()->route('bank-soal.show', $bank)
            ->with('status', 'Bank soal diperbarui.');
    }

    public function destroy(QuestionBank $bank)
    {
        $this->authorizeOwner($bank);
        $bank->delete();
        return redirect()->route('bank-soal.index')
            ->with('status', 'Bank soal dihapus.');
    }

    /** Form tambah/edit soal */
    public function createQuestion(QuestionBank $bank)
    {
        $this->authorizeOwner($bank);
        $types        = self::$types;
        $difficulties = self::$difficulties;
        return view('bank-soal.question-form', compact('bank', 'types', 'difficulties'));
    }

    public function storeQuestion(Request $request, QuestionBank $bank)
    {
        $this->authorizeOwner($bank);

        $data = $request->validate([
            'type'       => 'required|in:single,multiple,true_false,essay',
            'content'    => 'required|string',
            'difficulty' => 'required|in:easy,medium,hard',
            'score'      => 'required|numeric|min:0|max:100',
            'answer_key' => 'nullable|string',
            'options'    => 'nullable|array',
            'options.*.content'    => 'required_with:options|string',
            'options.*.is_correct' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($data, $bank) {
            $question = $bank->questions()->create([
                'type'       => $data['type'],
                'content'    => $data['content'],
                'difficulty' => $data['difficulty'],
                'score'      => $data['score'],
                'answer_key' => $data['answer_key'] ?? null,
            ]);

            if (in_array($data['type'], ['single', 'multiple', 'true_false'])) {
                foreach ($data['options'] ?? [] as $i => $opt) {
                    if (empty(trim($opt['content'] ?? ''))) continue;
                    $question->options()->create([
                        'content'    => $opt['content'],
                        'is_correct' => !empty($opt['is_correct']),
                        'order'      => $i,
                    ]);
                }
            }
        });

        return redirect()->route('bank-soal.show', $bank)
            ->with('status', 'Soal berhasil ditambahkan.');
    }

    public function editQuestion(QuestionBank $bank, Question $question)
    {
        $this->authorizeOwner($bank);
        abort_unless($question->question_bank_id === $bank->id, 404);
        $question->load('options');
        $types        = self::$types;
        $difficulties = self::$difficulties;
        return view('bank-soal.question-form', compact('bank', 'question', 'types', 'difficulties'));
    }

    public function updateQuestion(Request $request, QuestionBank $bank, Question $question)
    {
        $this->authorizeOwner($bank);
        abort_unless($question->question_bank_id === $bank->id, 404);

        $data = $request->validate([
            'type'       => 'required|in:single,multiple,true_false,essay',
            'content'    => 'required|string',
            'difficulty' => 'required|in:easy,medium,hard',
            'score'      => 'required|numeric|min:0|max:100',
            'answer_key' => 'nullable|string',
            'options'    => 'nullable|array',
            'options.*.content'    => 'required_with:options|string',
            'options.*.is_correct' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($data, $question) {
            $question->update([
                'type'       => $data['type'],
                'content'    => $data['content'],
                'difficulty' => $data['difficulty'],
                'score'      => $data['score'],
                'answer_key' => $data['answer_key'] ?? null,
            ]);

            if (in_array($data['type'], ['single', 'multiple', 'true_false'])) {
                $question->options()->delete();
                foreach ($data['options'] ?? [] as $i => $opt) {
                    if (empty(trim($opt['content'] ?? ''))) continue;
                    $question->options()->create([
                        'content'    => $opt['content'],
                        'is_correct' => !empty($opt['is_correct']),
                        'order'      => $i,
                    ]);
                }
            }
        });

        return redirect()->route('bank-soal.show', $bank)
            ->with('status', 'Soal berhasil diperbarui.');
    }

    public function destroyQuestion(QuestionBank $bank, Question $question)
    {
        $this->authorizeOwner($bank);
        abort_unless($question->question_bank_id === $bank->id, 404);
        $question->delete();
        return back()->with('status', 'Soal dihapus.');
    }

    /** Download template Excel untuk import soal */
    public function downloadTemplate()
    {
        $this->authorizeStaff();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import Soal');

        $headers = [
            'A' => 'type',
            'B' => 'content',
            'C' => 'difficulty',
            'D' => 'score',
            'E' => 'option_a',
            'F' => 'option_b',
            'G' => 'option_c',
            'H' => 'option_d',
            'I' => 'option_e',
            'J' => 'correct_options',
            'K' => 'answer_key',
        ];
        foreach ($headers as $col => $label) {
            $sheet->setCellValue("{$col}1", $label);
        }

        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1B3D8C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $examples = [
            ['single',     'Berapakah hasil dari 5 × 8?',                    'easy',   10, '30', '35', '40', '45', '',  'C',    ''],
            ['multiple',   'Mana yang termasuk bilangan prima?',              'medium', 20, '2',  '3',  '4',  '5',  '',  'A,B,D',''],
            ['true_false', 'Matahari terbit dari arah barat.',                'easy',   5,  '',   '',   '',   '',   '',  'Salah',''],
            ['essay',      'Jelaskan pengertian fotosintesis secara singkat!', 'hard',   30, '',   '',   '',   '',   '',  '',     'Proses pembuatan makanan oleh tumbuhan menggunakan cahaya matahari.'],
        ];

        foreach ($examples as $rowIdx => $row) {
            $cols = array_keys($headers);
            foreach ($row as $colIdx => $value) {
                $sheet->setCellValue("{$cols[$colIdx]}" . ($rowIdx + 2), $value);
            }
        }

        $sheet->getStyle('A2:K5')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFF']],
        ]);

        $widths = ['A' => 14, 'B' => 55, 'C' => 12, 'D' => 8, 'E' => 22, 'F' => 22, 'G' => 22, 'H' => 22, 'I' => 15, 'J' => 18, 'K' => 45];
        foreach ($widths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        $sheet->freezePane('A2');

        // Tambahkan sheet petunjuk pengisian
        $guide = $spreadsheet->createSheet();
        $guide->setTitle('Petunjuk');
        $guide->setCellValue('A1', 'Petunjuk Pengisian Template Import Soal');
        $guide->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        $notes = [
            ['Kolom', 'Keterangan', 'Nilai yang diterima'],
            ['type',           'Jenis soal',           'single / multiple / true_false / essay'],
            ['content',        'Teks pertanyaan',       'Teks bebas (wajib diisi)'],
            ['difficulty',     'Tingkat kesulitan',     'easy / medium / hard  (default: medium)'],
            ['score',          'Nilai poin soal',        'Angka (default: 10)'],
            ['option_a – e',   'Teks pilihan jawaban',  'Teks bebas. Kosongkan jika tidak dipakai'],
            ['correct_options','Jawaban benar',         'single: "A"  |  multiple: "A,B,D"  |  true_false: "Benar" atau "Salah"  |  essay: kosong'],
            ['answer_key',     'Kunci/penjelasan',      'Diisi untuk tipe essay atau penjelasan tambahan'],
        ];
        foreach ($notes as $r => $cols) {
            foreach ($cols as $c => $val) {
                $guide->setCellValueByColumnAndRow($c + 1, $r + 3, $val);
            }
        }
        $guide->getStyle('A3:C3')->getFont()->setBold(true);
        $guide->getColumnDimension('A')->setWidth(18);
        $guide->getColumnDimension('B')->setWidth(26);
        $guide->getColumnDimension('C')->setWidth(60);

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'template_import_soal.xlsx', [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template_import_soal.xlsx"',
        ]);
    }

    /** Import soal dari file Excel ke bank soal */
    public function importQuestions(Request $request, QuestionBank $bank)
    {
        $this->authorizeOwner($bank);

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new QuestionImport($bank);
        Excel::import($import, $request->file('file'));

        $msg = "{$import->imported} soal berhasil diimport.";
        if ($import->skipped > 0) {
            $msg .= " {$import->skipped} baris dilewati (tipe tidak valid atau konten kosong).";
        }

        return back()->with('status', $msg);
    }

    /** Tambahkan soal-soal dari bank ini ke sebuah quiz */
    public function attachToQuiz(Request $request, QuestionBank $bank)
    {
        $this->authorizeOwner($bank);
        $data = $request->validate([
            'quiz_id'      => 'required|exists:quizzes,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'exists:questions,id',
        ]);

        $quiz      = Quiz::findOrFail($data['quiz_id']);
        $maxOrder  = $quiz->questions()->max('quiz_question.order') ?? 0;

        foreach ($data['question_ids'] as $i => $qid) {
            // Tidak duplikat jika sudah ada
            if (!$quiz->questions()->where('questions.id', $qid)->exists()) {
                $quiz->questions()->attach($qid, ['order' => $maxOrder + $i + 1]);
            }
        }

        $count = count($data['question_ids']);
        return back()->with('status', "{$count} soal berhasil ditambahkan ke ujian.");
    }
}
