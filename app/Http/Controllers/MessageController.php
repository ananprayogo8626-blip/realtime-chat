<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\Room;
use App\Support\SafeBroadcast;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function fetch(Request $request, Room $room) {
        if (!$room->users()->where('user_id', auth()->id())->exists()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $afterId = (int) $request->query('after', 0);

        $messages = $room->messages()
            ->with('user')
            ->when($afterId > 0, fn($q) => $q->where('id', '>', $afterId))
            ->orderBy('id')
            ->get();

        return response()->json($messages->map(fn(Message $msg) => $this->formatMessage($msg)));
    }

    public function store(Request $request, Room $room) {
        if (!$room->users()->where('user_id', auth()->id())->exists()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate(['body' => 'required|string']);

        $message = Message::create([
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'body'    => $request->body,
        ]);

        $message->load('user');
        SafeBroadcast::send(new MessageSent($message), toOthers: true);

        return response()->json($this->formatMessage($message));
    }

    public function destroy(Message $message) {
        if ($message->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $message->delete();

        return response()->json(['success' => true]);
    }

    private function formatMessage(Message $message): array {
        return [
            'id'         => $message->id,
            'body'       => $message->body,
            'user'       => $message->user->name,
            'user_id'    => $message->user_id,
            'created_at' => $message->created_at->format('H:i'),
        ];
    }
}