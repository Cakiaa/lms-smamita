<?php

namespace App\Imports;

use App\Models\QuestionBank;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class QuestionImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public int $imported = 0;
    public int $skipped  = 0;

    public function __construct(private QuestionBank $bank) {}

    public function collection(Collection $rows): void
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $type    = strtolower(trim($row['type'] ?? ''));
                $content = trim($row['content'] ?? '');

                if (! in_array($type, ['single', 'multiple', 'true_false', 'essay']) || $content === '') {
                    $this->skipped++;
                    continue;
                }

                $difficulty = strtolower(trim($row['difficulty'] ?? 'medium'));
                if (! in_array($difficulty, ['easy', 'medium', 'hard'])) {
                    $difficulty = 'medium';
                }

                $score = is_numeric($row['score'] ?? null) ? (float) $row['score'] : 10;

                $question = $this->bank->questions()->create([
                    'type'       => $type,
                    'content'    => $content,
                    'difficulty' => $difficulty,
                    'score'      => $score,
                    'answer_key' => trim($row['answer_key'] ?? '') ?: null,
                ]);

                if ($type === 'true_false') {
                    $correct = strtolower(trim($row['correct_options'] ?? ''));
                    $isBenar = in_array($correct, ['benar', 'true', 'b', '1']);
                    $question->options()->createMany([
                        ['content' => 'Benar', 'is_correct' => $isBenar,  'order' => 0],
                        ['content' => 'Salah', 'is_correct' => ! $isBenar, 'order' => 1],
                    ]);
                } elseif (in_array($type, ['single', 'multiple'])) {
                    $correctLetters = array_filter(array_map(
                        'strtoupper',
                        array_map('trim', explode(',', $row['correct_options'] ?? ''))
                    ));

                    $optionColumns = [
                        'A' => 'option_a',
                        'B' => 'option_b',
                        'C' => 'option_c',
                        'D' => 'option_d',
                        'E' => 'option_e',
                    ];

                    $order = 0;
                    foreach ($optionColumns as $letter => $col) {
                        $optContent = trim($row[$col] ?? '');
                        if ($optContent === '') continue;
                        $question->options()->create([
                            'content'    => $optContent,
                            'is_correct' => in_array($letter, $correctLetters),
                            'order'      => $order++,
                        ]);
                    }
                }

                $this->imported++;
            }
        });
    }
}
