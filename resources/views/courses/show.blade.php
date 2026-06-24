@extends('layouts.app')
@section('title', $course->title)@section('heading', $course->title)
@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3"><div class="card-body">
            <p class="text-muted">{{ $course->description }}</p>
            @if ($course->objectives)
                <h6 class="fw-bold">Target Pembelajaran</h6>
                <ul class="small">@foreach ($course->objectives as $o)<li>{{ $o }}</li>@endforeach</ul>
            @endif
        </div></div>
        @foreach ($course->modules as $m)
            <div class="card mb-2"><div class="card-body">
                <h6 class="fw-bold mb-2"><i class="bi bi-folder2 text-primary"></i> {{ $m->title }}</h6>
                @foreach ($m->chapters as $ch)
                    @foreach ($ch->materials as $mat)
                        <a href="{{ $enrolled ? route('courses.learn', [$course, $mat]) : '#' }}" class="d-block small text-decoration-none py-1 {{ $enrolled ? '' : 'text-muted' }}">
                            <i class="bi bi-play-circle"></i> {{ $mat->title }}
                        </a>
                    @endforeach
                @endforeach
            </div></div>
        @endforeach
    </div>
    <div class="col-lg-4">
        <div class="card"><div class="card-body text-center">
            <div class="fs-4 fw-bold mb-2">{{ $course->is_free ? 'Gratis' : 'Rp '.number_format($course->price,0,',','.') }}</div>
            @if ($enrolled)
                <span class="badge text-bg-success mb-2">Sudah terdaftar</span>
            @else
                <form method="POST" action="{{ route('courses.enroll', $course) }}">@csrf
                    <button class="btn btn-primary w-100">Daftar Kursus</button></form>
            @endif
            <hr>
            <div class="small text-muted text-start">
                <div><i class="bi bi-bar-chart"></i> Level: {{ ucfirst($course->level) }}</div>
                <div><i class="bi bi-clock"></i> Durasi: {{ $course->duration_minutes }} menit</div>
                <div><i class="bi bi-person-video3"></i> {{ $course->instructor?->name }}</div>
            </div>
        </div></div>
    </div>
</div>
@endsection
