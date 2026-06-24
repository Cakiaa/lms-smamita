<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\QuizAttempt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        // Single aggregate instead of 2 separate Enrollment COUNT queries
        $enroll = Enrollment::selectRaw('COUNT(*) as total, SUM(status = "completed") as done')->first();

        $summary = [
            'avg_score'  => round(QuizAttempt::whereNotNull('score')->avg('score') ?? 0, 1),
            'completion' => round($enroll->done / max($enroll->total, 1) * 100, 1),
            'attendance' => Attendance::where('status', 'present')->count(),
            'revenue'    => Payment::where('status', 'success')->sum('amount'),
        ];
        return view('admin.reports.index', compact('summary'));
    }

    public function grades()
    {
        $rows = QuizAttempt::with('user', 'quiz')->whereNotNull('score')->latest()->paginate(30);
        return view('admin.reports.grades', compact('rows'));
    }

    public function attendance()
    {
        $rows = Attendance::with('user', 'session')->latest()->paginate(30);
        return view('admin.reports.attendance', compact('rows'));
    }

    public function revenue()
    {
        $rows = Payment::with('user', 'invoice')->where('status', 'success')->latest()->paginate(30);
        $total = Payment::where('status', 'success')->sum('amount');
        return view('admin.reports.revenue', compact('rows', 'total'));
    }

    /** Export generik: ?type=grades|attendance|revenue & ?format=pdf|excel */
    public function export(Request $request)
    {
        $type = $request->string('type', 'grades')->value();
        $format = $request->string('format', 'pdf')->value();

        // Limit to 2000 rows to prevent memory exhaustion on large datasets
        $data = match ($type) {
            'attendance' => Attendance::with('user', 'session')->latest()->limit(2000)->get(),
            'revenue'    => Payment::with('user')->where('status', 'success')->latest()->limit(2000)->get(),
            default      => QuizAttempt::with('user', 'quiz')->whereNotNull('score')->latest()->limit(2000)->get(),
        };

        if ($format === 'excel' && $type === 'grades') {
            return Excel::download(new UsersExport, "report-{$type}.xlsx"); // contoh; ganti export khusus bila perlu
        }

        $pdf = Pdf::loadView('admin.reports.pdf', ['type' => $type, 'rows' => $data]);
        return $pdf->download("report-{$type}.pdf");
    }
}
