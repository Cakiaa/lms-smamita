<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    // ─── Midtrans ────────────────────────────────────────────────────────────

    public function midtrans(Request $request)
    {
        $payload = $request->all();
        Log::channel('stack')->info('Midtrans webhook', ['payload' => $payload]);

        $serverKey = config('services.midtrans.server_key');
        $expected  = hash('sha512',
            ($payload['order_id']          ?? '') .
            ($payload['status_code']       ?? '') .
            ($payload['gross_amount']      ?? '') .
            $serverKey
        );

        if ($expected !== ($payload['signature_key'] ?? '')) {
            Log::warning('Midtrans signature mismatch');
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::where('reference', $payload['order_id'] ?? '')->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus       = $payload['fraud_status']       ?? 'accept';

        $newStatus = match (true) {
            $transactionStatus === 'capture' && $fraudStatus === 'accept' => 'success',
            $transactionStatus === 'settlement'                           => 'success',
            in_array($transactionStatus, ['deny', 'cancel', 'expire'])   => 'failed',
            $transactionStatus === 'refund'                               => 'refunded',
            default                                                       => null,
        };

        if ($newStatus) {
            $this->applyPaymentStatus($payment, $newStatus, $payload);
        }

        return response()->json(['message' => 'ok']);
    }

    // ─── Xendit ──────────────────────────────────────────────────────────────

    public function xendit(Request $request)
    {
        $callbackToken = config('services.xendit.secret_key');
        if ($request->header('x-callback-token') !== $callbackToken) {
            Log::warning('Xendit callback token mismatch');
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $payload = $request->all();
        Log::channel('stack')->info('Xendit webhook', ['payload' => $payload]);

        $payment = Payment::where('reference', $payload['external_id'] ?? '')->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $newStatus = match ($payload['status'] ?? '') {
            'PAID', 'SETTLED' => 'success',
            'EXPIRED'         => 'failed',
            default           => null,
        };

        if ($newStatus) {
            $this->applyPaymentStatus($payment, $newStatus, $payload);
        }

        return response()->json(['message' => 'ok']);
    }

    // ─── Shared ──────────────────────────────────────────────────────────────

    private function applyPaymentStatus(Payment $payment, string $status, array $payload): void
    {
        $payment->update([
            'status'         => $status,
            'payload'        => $payload,
            'paid_at'        => $status === 'success' ? now() : null,
            'payment_method' => $payload['payment_type'] ?? $payload['payment_method'] ?? $payment->payment_method,
        ]);

        $invoice = $payment->invoice;
        if (!$invoice) return;

        if ($status === 'success') {
            $invoice->update(['status' => 'paid']);
            // Auto-enroll student into the course on successful payment
            if ($invoice->course_id) {
                $invoice->user->courses()->syncWithoutDetaching([
                    $invoice->course_id => ['status' => 'active', 'progress' => 0],
                ]);
            }
        } elseif (in_array($status, ['failed', 'refunded'])) {
            $invoice->update(['status' => $status === 'refunded' ? 'refunded' : 'expired']);
        }
    }
}
