<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN])) {
            $invoices = Invoice::with('user', 'course', 'payments')
                ->latest()->paginate(20);
        } else {
            $invoices = Invoice::with('course', 'payments')
                ->where('user_id', $user->id)
                ->latest()->paginate(20);
        }

        return view('payments.index', compact('invoices'));
    }

    /** Buat invoice + redirect ke Midtrans Snap */
    public function checkout(Request $request, Course $course)
    {
        $user = auth()->user();

        // Prevent duplicate unpaid invoice
        $existing = Invoice::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'unpaid')
            ->first();

        if ($existing) {
            return redirect()->route('payments.index')
                ->with('status', 'Tagihan sudah ada. Selesaikan pembayaran terlebih dahulu.');
        }

        $amount  = $course->price;
        $tax     = round($amount * 0.11, 2); // PPN 11%
        $total   = $amount + $tax;
        $invoiceNo = 'INV/' . date('Ymd') . '/' . strtoupper(Str::random(6));

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNo,
            'user_id'        => $user->id,
            'course_id'      => $course->id,
            'amount'         => $amount,
            'tax'            => $tax,
            'total'          => $total,
            'status'         => 'unpaid',
            'due_at'         => now()->addDay(),
        ]);

        $reference = 'LMS-' . $invoice->id . '-' . Str::random(6);

        $payment = Payment::create([
            'invoice_id'     => $invoice->id,
            'user_id'        => $user->id,
            'gateway'        => 'midtrans',
            'reference'      => $reference,
            'amount'         => $total,
            'status'         => 'pending',
        ]);

        // Midtrans Snap token
        $snapToken = $this->getMidtransSnapToken($payment, $invoice, $course, $user);

        return view('payments.checkout', compact('invoice', 'payment', 'snapToken', 'course'));
    }

    private function getMidtransSnapToken(Payment $payment, Invoice $invoice, Course $course, $user): ?string
    {
        if (!config('services.midtrans.server_key')) return null;

        \Midtrans\Config::$serverKey    = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production', false);
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => $payment->reference,
                'gross_amount' => (int) $invoice->total,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
                'phone'      => $user->phone ?? '',
            ],
            'item_details' => [[
                'id'       => $course->id,
                'price'    => (int) $course->price,
                'quantity' => 1,
                'name'     => Str::limit($course->title, 50),
            ], [
                'id'       => 'tax',
                'price'    => (int) $invoice->tax,
                'quantity' => 1,
                'name'     => 'PPN 11%',
            ]],
        ];

        try {
            return \Midtrans\Snap::getSnapToken($params);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Midtrans Snap error: ' . $e->getMessage());
            return null;
        }
    }
}
