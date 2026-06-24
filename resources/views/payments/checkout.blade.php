@extends('layouts.guest')
@section('title','Pembayaran')
@section('content')

<h5 class="fw-bold mb-1">Selesaikan Pembayaran</h5>
<p class="text-muted small mb-4">{{ $course->title }}</p>

<div class="border rounded p-3 mb-4 small">
    <div class="d-flex justify-content-between mb-1">
        <span>Harga kursus</span>
        <span>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
    </div>
    <div class="d-flex justify-content-between mb-1 text-muted">
        <span>PPN 11%</span>
        <span>Rp {{ number_format($invoice->tax, 0, ',', '.') }}</span>
    </div>
    <hr class="my-2">
    <div class="d-flex justify-content-between fw-bold">
        <span>Total</span>
        <span style="color:#1B3D8C;">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
    </div>
</div>

<div class="small text-muted mb-3">
    No. Invoice: <strong>{{ $invoice->invoice_number }}</strong><br>
    Berlaku hingga: {{ $invoice->due_at->format('d M Y, H:i') }}
</div>

@if($snapToken)
    <button id="pay-btn" class="btn w-100 text-white" style="background:#1B3D8C;">
        <i class="bi bi-credit-card me-2"></i>Bayar Sekarang
    </button>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
    document.getElementById('pay-btn').addEventListener('click', function () {
        snap.pay('{{ $snapToken }}', {
            onSuccess: () => { window.location = '{{ route('payments.index') }}'; },
            onPending: () => { window.location = '{{ route('payments.index') }}'; },
            onError:   (r) => alert('Pembayaran gagal: ' + (r.status_message ?? '')),
        });
    });
    </script>
@else
    <div class="alert alert-warning small">
        Gateway Midtrans belum dikonfigurasi. Isi <code>MIDTRANS_SERVER_KEY</code> &amp; <code>MIDTRANS_CLIENT_KEY</code> di <code>.env</code>.
    </div>
@endif

<div class="text-center mt-3">
    <a href="{{ route('payments.index') }}" class="small text-muted">Bayar nanti</a>
</div>
@endsection
