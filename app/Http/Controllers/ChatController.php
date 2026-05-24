<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index() {
        $groups = auth()->user()->rooms()->where('type', 'group')->get();
        $users = User::all();
        return view('chat.index', compact('groups', 'users'));
    }

    public function show(Room $room) {
        if (!$room->users()->where('user_id', auth()->id())->exists()) {
            abort(403);
        }

        $messages = $room->messages()->with('user')->latest()->take(50)->get()->reverse();
        $users = User::all();
        $groups = auth()->user()->rooms()->where('type', 'group')->get();

        $roomDisplayName = $room->name;
        if ($room->type === 'private') {
            $otherUser = $room->users()->where('users.id', '!=', auth()->id())->first();
            $roomDisplayName = $otherUser?->name ?? $room->name;
        }

        return view('chat.show', compact('room', 'messages', 'users', 'groups', 'roomDisplayName'));
    }

    public function createRoom(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:private,group',
        ]);

        $room = Room::create($request->only('name', 'type'));

        // Kalau group, masukkan SEMUA user ke dalam grup
        if ($request->type === 'group') {
            $allUserIds = User::pluck('id')->toArray();
            $room->users()->attach($allUserIds);
        } else {
            $room->users()->attach(auth()->id());
        }

        return redirect()->route('chat.show', $room);
    }

    public function privateChat(User $user) {
        $authId = auth()->id();
        $userId = $user->id;

        // Cari room private 1-on-1 yang sudah ada (hanya 2 user)
        $room = Room::where('type', 'private')
            ->whereHas('users', fn($q) => $q->whereIn('user_id', [$authId, $userId]), '=', 2)
            ->first();

        // Kalau belum ada, buat baru
        if (!$room) {
            $room = Room::create([
                'name' => 'private-' . $authId . '-' . $userId,
                'type' => 'private',
            ]);
            $room->users()->attach([$authId, $userId]);
        }

        return redirect()->route('chat.show', $room);
    }
}