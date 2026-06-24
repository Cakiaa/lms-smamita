@extends('layouts.app')
@section('title','Chat')
@section('content')

@php $me = auth()->user(); @endphp

<div class="card border-0 shadow-sm" style="height:calc(100vh - 140px);min-height:500px;">
    <div class="row g-0 h-100">

        {{-- ── Room list ────────────────────────────────── --}}
        <div class="col-md-3 border-end d-flex flex-column" style="max-height:100%;">
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
                <span class="fw-semibold small" style="color:#1B3D8C;">Percakapan</span>
                <button class="btn btn-sm" style="background:#F5A623;color:#fff;font-size:.7rem;"
                        data-bs-toggle="modal" data-bs-target="#modalNewChat">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="overflow-auto flex-grow-1">
            @forelse($rooms as $room)
                @php
                    $other   = $room->type === 'private' ? $room->users->firstWhere('id', '!=', $me->id) : null;
                    $preview = $room->messages->first();
                    $isActive = $activeRoom?->id === $room->id;
                @endphp
                <a href="{{ route('chat.show', $room) }}"
                   class="d-flex align-items-center gap-2 px-3 py-2 text-decoration-none border-bottom"
                   style="{{ $isActive ? 'background:rgba(27,61,140,.08);' : '' }}">
                    <div class="rounded-circle d-grid flex-shrink-0"
                         style="width:36px;height:36px;background:#1B3D8C;place-items:center;color:#fff;font-size:.75rem;font-weight:700;">
                        {{ $other ? $other->initials : substr($room->name ?? 'G', 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <div class="small fw-semibold text-dark lh-1 mb-1">
                            {{ $other?->name ?? ($room->name ?? 'Grup') }}
                        </div>
                        <div class="text-muted" style="font-size:.7rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:150px;">
                            {{ Str::limit($preview?->body ?? '–', 35) }}
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center py-5 text-muted small">Belum ada percakapan.</div>
            @endforelse
            </div>
        </div>

        {{-- ── Messages ─────────────────────────────────── --}}
        <div class="col-md-9 d-flex flex-column" style="max-height:100%;">
            @if($activeRoom)
            @php
                $otherUser = $activeRoom->type === 'private'
                    ? $activeRoom->users->firstWhere('id', '!=', $me->id)
                    : null;
            @endphp

            {{-- Header --}}
            <div class="p-3 border-bottom d-flex align-items-center gap-3">
                <div class="rounded-circle d-grid flex-shrink-0"
                     style="width:36px;height:36px;background:#1B3D8C;place-items:center;color:#fff;font-size:.8rem;font-weight:700;">
                    {{ $otherUser ? $otherUser->initials : substr($activeRoom->name ?? 'G', 0, 1) }}
                </div>
                <div>
                    <div class="fw-semibold small">{{ $otherUser?->name ?? ($activeRoom->name ?? 'Grup') }}</div>
                    @if($otherUser)
                        <div class="text-muted" style="font-size:.7rem;">{{ $otherUser->email }}</div>
                    @endif
                </div>
            </div>

            {{-- Messages area --}}
            <div id="msg-list" class="flex-grow-1 overflow-auto p-3 d-flex flex-column gap-2">
                @foreach($messages as $msg)
                    @php $isMine = $msg->user_id === $me->id; @endphp
                    <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }}" data-msg-id="{{ $msg->id }}">
                        @if(!$isMine)
                        <div class="rounded-circle d-grid flex-shrink-0 me-2"
                             style="width:28px;height:28px;background:#F5A623;place-items:center;color:#fff;font-size:.65rem;font-weight:700;align-self:flex-end;">
                            {{ $msg->user->initials }}
                        </div>
                        @endif
                        <div style="max-width:65%;">
                            @if(!$isMine)
                                <div class="text-muted mb-1" style="font-size:.7rem;">{{ $msg->user->name }}</div>
                            @endif
                            <div class="rounded-3 px-3 py-2 small"
                                 style="{{ $isMine ? 'background:#1B3D8C;color:#fff;' : 'background:#f0f4fb;color:#1a1a2e;' }}">
                                @if($msg->body){{ $msg->body }}@endif
                                @if($msg->attachment)
                                    <div class="{{ $msg->body ? 'mt-1' : '' }}">
                                        <a href="{{ Storage::url($msg->attachment) }}" target="_blank"
                                           class="{{ $isMine ? 'text-white' : 'text-primary' }} small">
                                            <i class="bi bi-paperclip me-1"></i>Lampiran
                                        </a>
                                    </div>
                                @endif
                            </div>
                            <div class="text-muted mt-1 {{ $isMine ? 'text-end' : '' }}" style="font-size:.65rem;">
                                {{ $msg->created_at->format('H:i') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Input --}}
            <div class="p-3 border-top">
                <form id="chat-form" class="d-flex gap-2" enctype="multipart/form-data">
                    @csrf
                    <input type="text" id="msg-input" class="form-control form-control-sm"
                           placeholder="Tulis pesan…" autocomplete="off">
                    <label class="btn btn-sm btn-light" style="cursor:pointer;" title="Lampiran">
                        <i class="bi bi-paperclip"></i>
                        <input type="file" id="msg-file" class="d-none">
                    </label>
                    <button type="submit" class="btn btn-sm" style="background:#1B3D8C;color:#fff;">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </form>
                <div id="file-preview" class="text-muted mt-1 d-none" style="font-size:.7rem;"></div>
            </div>

            @else
            <div class="flex-grow-1 d-flex align-items-center justify-content-center text-muted">
                <div class="text-center">
                    <i class="bi bi-chat-dots fs-1 d-block mb-2" style="opacity:.2;"></i>
                    Pilih percakapan untuk memulai.
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal: new DM --}}
<div class="modal fade" id="modalNewChat" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3D8C;">
                <h6 class="modal-title text-white fw-bold">Pesan Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('chat.dm') }}">@csrf
                <div class="modal-body">
                    <label class="form-label small fw-semibold">Kirim ke</label>
                    <select name="user_id" class="form-select">
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-sm text-white" style="background:#1B3D8C;">Mulai Chat</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($activeRoom)
<script type="module">
import Echo from '/node_modules/laravel-echo/dist/echo.esm.js';
import Pusher from '/node_modules/pusher-js/dist/esm/index.js';

window.Pusher = Pusher;
const echo = new Echo({
    broadcaster:      'reverb',
    key:              '{{ env('VITE_REVERB_APP_KEY') }}',
    wsHost:           '{{ env('VITE_REVERB_HOST', 'localhost') }}',
    wsPort:           {{ env('VITE_REVERB_PORT', 8080) }},
    wssPort:          {{ env('VITE_REVERB_PORT', 8080) }},
    forceTLS:         false,
    enabledTransports:['ws'],
});

const roomId = {{ $activeRoom->id }};
const meId   = {{ $me->id }};
const list   = document.getElementById('msg-list');

// Scroll to bottom on load
list.scrollTop = list.scrollHeight;

// Listen for new messages
echo.private(`chat.${roomId}`).listen('MessageSent', data => {
    if (data.user.id !== meId) appendMessage(data, false);
});

// Send message
const form     = document.getElementById('chat-form');
const input    = document.getElementById('msg-input');
const fileEl   = document.getElementById('msg-file');
const preview  = document.getElementById('file-preview');

fileEl.addEventListener('change', () => {
    if (fileEl.files[0]) {
        preview.textContent = '📎 ' + fileEl.files[0].name;
        preview.classList.remove('d-none');
    }
});

form.addEventListener('submit', async e => {
    e.preventDefault();
    const body = input.value.trim();
    const file = fileEl.files[0];
    if (!body && !file) return;

    const fd = new FormData();
    fd.append('_token', document.querySelector('[name=_token]').value);
    if (body) fd.append('body', body);
    if (file) fd.append('attachment', file);

    input.value = '';
    fileEl.value = '';
    preview.classList.add('d-none');

    const res  = await fetch('{{ route('chat.send', $activeRoom) }}', { method: 'POST', body: fd });
    const data = await res.json();
    if (res.ok) appendMessage(data, true);
});

function appendMessage(msg, mine) {
    const wrap = document.createElement('div');
    wrap.className = `d-flex ${mine ? 'justify-content-end' : 'justify-content-start'}`;
    wrap.dataset.msgId = msg.id;

    const avatar = mine ? '' : `
        <div class="rounded-circle d-grid flex-shrink-0 me-2"
             style="width:28px;height:28px;background:#F5A623;place-items:center;color:#fff;font-size:.65rem;font-weight:700;align-self:flex-end;">
            ${msg.user.initials}
        </div>`;

    const nameRow = mine ? '' : `<div class="text-muted mb-1" style="font-size:.7rem;">${msg.user.name}</div>`;
    const attRow  = msg.attachment
        ? `<div><a href="${msg.attachment}" target="_blank" class="${mine ? 'text-white' : 'text-primary'} small"><i class="bi bi-paperclip me-1"></i>Lampiran</a></div>`
        : '';
    const time = new Date(msg.created_at).toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});
    const bg   = mine ? 'background:#1B3D8C;color:#fff;' : 'background:#f0f4fb;color:#1a1a2e;';

    wrap.innerHTML = `${avatar}
        <div style="max-width:65%;">
            ${nameRow}
            <div class="rounded-3 px-3 py-2 small" style="${bg}">
                ${msg.body ?? ''}${attRow}
            </div>
            <div class="text-muted mt-1 ${mine ? 'text-end' : ''}" style="font-size:.65rem;">${time}</div>
        </div>`;

    list.appendChild(wrap);
    list.scrollTop = list.scrollHeight;
}
</script>
@endif

@endsection
