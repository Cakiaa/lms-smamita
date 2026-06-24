<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $rooms = $user->chatRooms()->with(['users', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->latest('updated_at')
            ->get();

        $activeRoom = $rooms->first();
        $messages   = $activeRoom
            ? $activeRoom->messages()->with('user')->latest()->limit(50)->get()->reverse()->values()
            : collect();

        // Daftar user untuk membuat DM baru — dipindah dari blade ke sini
        $users = User::where('id', '!=', $user->id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('chat.index', compact('rooms', 'activeRoom', 'messages', 'users'));
    }

    public function show(ChatRoom $room)
    {
        $this->authorizeRoom($room);

        // Mark messages as read
        $room->users()->updateExistingPivot(auth()->id(), ['last_read_at' => now()]);

        $messages = $room->messages()->with('user')->latest()->limit(50)->get()->reverse()->values();

        if (request()->wantsJson()) {
            return response()->json(['messages' => $messages]);
        }

        $rooms      = auth()->user()->chatRooms()->with(['users', 'messages' => fn ($q) => $q->latest()->limit(1)])->get();
        $activeRoom = $room;

        return view('chat.index', compact('rooms', 'activeRoom', 'messages'));
    }

    public function send(Request $request, ChatRoom $room)
    {
        $this->authorizeRoom($room);

        $data = $request->validate([
            'body'       => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|max:10240',
        ]);

        if (empty($data['body']) && !$request->hasFile('attachment')) {
            return response()->json(['error' => 'Pesan tidak boleh kosong.'], 422);
        }

        $attachPath = null;
        if ($request->hasFile('attachment')) {
            $attachPath = $request->file('attachment')->store('chat', 'public');
        }

        $message = ChatMessage::create([
            'chat_room_id' => $room->id,
            'user_id'      => auth()->id(),
            'body'         => $data['body'] ?? null,
            'attachment'   => $attachPath,
        ]);

        $room->touch();
        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'id'         => $message->id,
            'body'       => $message->body,
            'attachment' => $message->attachment ? Storage::url($message->attachment) : null,
            'created_at' => $message->created_at->toISOString(),
            'user'       => ['id' => auth()->id(), 'name' => auth()->user()->name, 'initials' => auth()->user()->initials],
        ]);
    }

    /** Create or fetch existing DM room between two users */
    public function createDm(Request $request)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $me     = auth()->id();
        $other  = (int) $request->user_id;

        abort_if($me === $other, 422);

        // Find existing private room with exactly these two members
        $room = ChatRoom::where('type', 'private')
            ->whereHas('users', fn ($q) => $q->where('user_id', $me))
            ->whereHas('users', fn ($q) => $q->where('user_id', $other))
            ->withCount('users')
            ->having('users_count', 2)
            ->first();

        if (!$room) {
            $room = ChatRoom::create(['type' => 'private', 'created_by' => $me]);
            $room->users()->attach([$me, $other]);
        }

        return redirect()->route('chat.show', $room);
    }

    private function authorizeRoom(ChatRoom $room): void
    {
        abort_unless($room->users()->where('user_id', auth()->id())->exists(), 403);
    }
}
