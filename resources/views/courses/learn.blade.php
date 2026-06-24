@extends('layouts.app')
@section('title', $material->title)@section('heading', $material->title)
@section('content')
<div class="card"><div class="card-body">
    @switch($material->type)
        @case('video')
            @if ($material->video_source === 'youtube')
                <div class="ratio ratio-16x9"><iframe src="{{ $material->external_url }}" allowfullscreen></iframe></div>
            @else
                <video id="player" class="w-100 rounded" controls src="{{ $material->file_path ? Storage::url($material->file_path) : $material->external_url }}"></video>
            @endif
            @break
        @case('pdf')
            <div class="ratio ratio-1x1"><iframe src="{{ Storage::url($material->file_path) }}"></iframe></div>
            @break
        @case('html')
            <div>{!! $material->html_content !!}</div>
            @break
        @default
            <a href="{{ $material->external_url ?? Storage::url($material->file_path) }}" class="btn btn-primary" target="_blank">Buka Materi</a>
    @endswitch
    <button id="markDone" class="btn btn-success mt-3"><i class="bi bi-check2"></i> Tandai Selesai</button>
</div></div>

<script>
// Resume last watch + tracking durasi
const url = "{{ route('materials.progress', $material) }}";
const csrf = document.querySelector('meta[name=csrf-token]').content;
const player = document.getElementById('player');
const lastPos = {{ $progress->last_position_seconds ?? 0 }};
if (player) {
    player.addEventListener('loadedmetadata', () => { if (lastPos) player.currentTime = lastPos; });
    setInterval(() => {
        if (player && !player.paused) {
            fetch(url, { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
                body: JSON.stringify({ position: Math.floor(player.currentTime), watched: Math.floor(player.currentTime) }) });
        }
    }, 10000);
}
document.getElementById('markDone').addEventListener('click', () => {
    fetch(url, { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
        body: JSON.stringify({ completed: true, position: player ? Math.floor(player.currentTime) : 0 }) })
        .then(() => location.reload());
});
</script>
@endsection
