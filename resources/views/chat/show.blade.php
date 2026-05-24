<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $room->name }} - Chat App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; display: flex; height: 100vh; overflow: hidden; }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background: #4a1515;
            color: white;
            display: flex;
            flex-direction: column;
            height: 100vh;
            flex-shrink: 0;
        }
        .sidebar-header { padding: 20px; border-bottom: 1px solid #5c2020; }
        .sidebar-header h1 { font-size: 18px; font-weight: bold; display: flex; align-items: center; gap: 8px; }
        .sidebar-header p { font-size: 13px; color: #8899aa; margin-top: 4px; }
        .btn-logout {
            margin-top: 8px;
            background: transparent;
            border: 1px solid #8899aa;
            color: #8899aa;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-logout:hover { background: #8899aa; color: white; }

        .sidebar-section { padding: 16px 20px 8px; font-size: 11px; color: #8899aa; letter-spacing: 1px; font-weight: 600; }

        .user-list { overflow-y: auto; padding: 0 10px; }
        .user-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px; border-radius: 8px;
            cursor: pointer; transition: background 0.2s;
            color: white; text-decoration: none;
        }
        .user-item:hover, .user-item.active { background: #5c2020; }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; background: #8899aa; flex-shrink: 0; }
        .status-dot.online { background: #4ade80; }

        .group-list { padding: 0 10px; flex: 1; overflow-y: auto; }
        .group-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px; border-radius: 8px;
            cursor: pointer; transition: background 0.2s;
            color: white; text-decoration: none;
        }
        .group-item:hover, .group-item.active { background: #5c2020; }
        .group-icon {
            width: 32px; height: 32px;
            background: #722f37; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
        }

        .sidebar-footer { padding: 16px; border-top: 1px solid #5c2020; margin-top: auto; }
        .btn-group {
            width: 100%; padding: 12px;
            background: #800000; color: white;
            border: none; border-radius: 8px;
            font-size: 14px; font-weight: 600;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-group:hover { background: #722f37; }

        /* MAIN CHAT AREA */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
            background: #faf5f5;
        }

        /* CHAT HEADER */
        .chat-header {
            padding: 16px 24px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .chat-header .room-icon {
            width: 40px; height: 40px;
            background: #800000; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 18px;
        }
        .chat-header .room-info h2 { font-size: 16px; font-weight: 600; color: #111; }
        .chat-header .room-info p { font-size: 12px; color: #888; }
        .back-btn {
            text-decoration: none; color: #800000;
            font-size: 13px; margin-right: 8px;
        }

        /* MESSAGES */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .msg-wrapper { display: flex; flex-direction: column; }
        .msg-wrapper.self { align-items: flex-end; }
        .msg-wrapper.other { align-items: flex-start; }

        .msg-name { font-size: 11px; color: #888; margin-bottom: 4px; padding: 0 4px; }
        .msg-wrapper.self .msg-name { display: none; }

        .msg-bubble {
            max-width: 65%;
            padding: 10px 14px;
            border-radius: 16px;
            font-size: 14px;
            line-height: 1.5;
            word-break: break-word;
        }
        .msg-wrapper.self .msg-bubble {
            background: #800000;
            color: white;
            border-bottom-right-radius: 4px;
        }
        .msg-wrapper.other .msg-bubble {
            background: white;
            color: #111;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.08);
        }

        .msg-time { font-size: 10px; color: #aaa; margin-top: 4px; padding: 0 4px; }

        /* TOMBOL HAPUS PESAN */
        .btn-delete {
            display: none;
            background: none;
            border: none;
            color: #ff4444;
            cursor: pointer;
            font-size: 11px;
            padding: 0 4px;
            margin-top: 4px;
        }
        .msg-wrapper:hover .btn-delete { display: inline; }

        .empty-chat {
            flex: 1; display: flex;
            flex-direction: column;
            align-items: center; justify-content: center;
            color: #aaa;
        }
        .empty-chat .icon { font-size: 48px; margin-bottom: 12px; }
        .empty-chat p { font-size: 14px; }

        /* INPUT AREA */
        .chat-input {
            padding: 16px 24px;
            background: white;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .chat-input input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 24px;
            font-size: 14px;
            outline: none;
            transition: border 0.2s;
        }
        .chat-input input:focus { border-color: #800000; }
        .btn-send {
            padding: 12px 20px;
            background: #800000; color: white;
            border: none; border-radius: 24px;
            font-size: 14px; font-weight: 600;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-send:hover { background: #722f37; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <h1>💬 Chat App</h1>
        <p>{{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>

    <div class="sidebar-section">CHAT PRIBADI</div>
    <div class="user-list">
        @foreach($users as $user)
            @if($user->id !== auth()->id())
            <a href="{{ route('chat.private', $user->id) }}" class="user-item">
                <span class="status-dot {{ $user->status === 'online' ? 'online' : '' }}" data-user-id="{{ $user->id }}"></span>
                <span>{{ $user->name }}</span>
            </a>
            @endif
        @endforeach
    </div>

    <div class="sidebar-section">GROUP CHATS</div>
    <div class="group-list">
        @foreach($groups as $group)
            <a href="{{ route('chat.show', $group) }}"
               class="group-item {{ $group->id === $room->id ? 'active' : '' }}">
                <div class="group-icon">#</div>
                <span style="font-size:14px;">{{ $group->name }}</span>
            </a>
        @endforeach
    </div>

    <div class="sidebar-footer">
        <button class="btn-group" onclick="document.getElementById('modalGroup').style.display='flex'">
            + Buat Group
        </button>
    </div>
</div>

<!-- MAIN CHAT -->
<div class="main">
    <!-- Header -->
    <div class="chat-header">
        <a href="{{ route('chat.index') }}" class="back-btn">←</a>
        <div class="room-icon">{{ $room->type === 'group' ? '#' : '👤' }}</div>
        <div class="room-info">
            <h2>{{ $roomDisplayName }}</h2>
            <p>{{ $room->type === 'group' ? 'Group Chat' : 'Private Chat' }}</p>
        </div>
    </div>

    <!-- Messages -->
    <div class="chat-messages" id="chat-box">
        @forelse($messages as $msg)
            <div class="msg-wrapper {{ $msg->user_id === auth()->id() ? 'self' : 'other' }}" data-msg-id="{{ $msg->id }}">
                <div class="msg-name">{{ $msg->user->name }}</div>
                <div class="msg-bubble">{{ $msg->body }}</div>
                <div style="display:flex; align-items:center; gap:6px;">
                    <div class="msg-time">{{ $msg->created_at->format('H:i') }}</div>
                    @if($msg->user_id === auth()->id())
                    <button class="btn-delete" onclick="deleteMessage({{ $msg->id }}, this)">🗑 hapus</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-chat">
                <div class="icon">💬</div>
                <p>Belum ada pesan. Mulai chat!</p>
            </div>
        @endforelse
    </div>

    <!-- Input -->
    <div class="chat-input">
        <input type="text" id="messageInput" placeholder="Ketik pesan..."
               onkeydown="if(event.key==='Enter') sendMessage()">
        <button class="btn-send" onclick="sendMessage()">Kirim</button>
    </div>
</div>

<!-- MODAL BUAT GROUP -->
<div style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:100; align-items:center; justify-content:center;" id="modalGroup">
    <div style="background:white; border-radius:12px; padding:24px; width:360px;">
        <h3 style="font-size:18px; font-weight:bold; margin-bottom:16px;">Buat Group Chat</h3>
        <form method="POST" action="{{ route('chat.create') }}">
            @csrf
            <input type="text" name="name" placeholder="Nama Group"
                   style="width:100%; padding:10px 12px; border:1px solid #ddd; border-radius:8px; font-size:14px; margin-bottom:12px;" required>
            <input type="hidden" name="type" value="group">
            <div style="display:flex; gap:8px; justify-content:flex-end;">
                <button type="button"
                    style="padding:10px 16px; border:1px solid #ddd; background:white; border-radius:8px; cursor:pointer;"
                    onclick="document.getElementById('modalGroup').style.display='none'">
                    Batal
                </button>
                <button type="submit"
                    style="padding:10px 16px; background:#800000; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">
                    Buat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const currentUserId = @json(auth()->id());
const messageStoreUrl = @json(route('messages.store', $room, false));
const messageFetchUrl = @json(route('messages.fetch', $room, false));
const currentUserName = @json(auth()->user()->name);
const messageDestroyUrl = @json(url('/messages'));
let lastMessageId = @json($messages->max('id') ?? 0);
const displayedIds = new Set(@json($messages->pluck('id')));

function escapeHtml(text) {
    const el = document.createElement('div');
    el.textContent = text ?? '';
    return el.innerHTML;
}

function scrollToBottom() {
    const box = document.getElementById('chat-box');
    box.scrollTop = box.scrollHeight;
}

function showMessage(msg) {
    if (displayedIds.has(msg.id)) return;
    displayedIds.add(msg.id);
    lastMessageId = Math.max(lastMessageId, msg.id);
    const isSelf = msg.user_id === currentUserId;
    appendMessage(msg.user, msg.body, isSelf, msg.created_at, msg.id);
}

function sendMessage() {
    const input = document.getElementById('messageInput');
    const btn = document.querySelector('.btn-send');
    const body = input.value.trim();
    if (!body) return;

    btn.disabled = true;
    axios.post(messageStoreUrl, { body })
        .then(res => {
            showMessage(res.data);
            input.value = '';
        })
        .catch(err => {
            alert(err.response?.data?.message || 'Gagal mengirim pesan.');
        })
        .finally(() => { btn.disabled = false; input.focus(); });
}

function pollMessages() {
    axios.get(messageFetchUrl, { params: { after: lastMessageId } })
        .then(res => res.data.forEach(showMessage))
        .catch(() => {});
}

function appendMessage(user, body, isSelf, time, id) {
    const box = document.getElementById('chat-box');

    // Hapus empty state jika ada
    const empty = box.querySelector('.empty-chat');
    if (empty) empty.remove();

    const wrapper = document.createElement('div');
    wrapper.className = 'msg-wrapper ' + (isSelf ? 'self' : 'other');
    wrapper.setAttribute('data-msg-id', id);
    const nameHtml = isSelf ? '' : `<div class="msg-name">${escapeHtml(user)}</div>`;
    wrapper.innerHTML = `
        ${nameHtml}
        <div class="msg-bubble">${escapeHtml(body)}</div>
        <div style="display:flex; align-items:center; gap:6px;">
            <div class="msg-time">${escapeHtml(time || '')}</div>
            ${isSelf ? `<button class="btn-delete" onclick="deleteMessage(${id}, this)">🗑 hapus</button>` : ''}
        </div>
    `;
    box.appendChild(wrapper);
    scrollToBottom();
}

function deleteMessage(id, btn) {
    if (!confirm('Hapus pesan ini?')) return;
    axios.delete(`${messageDestroyUrl}/${id}`).then(() => {
        displayedIds.delete(id);
        btn.closest('.msg-wrapper').remove();
    }).catch(() => alert('Gagal hapus pesan'));
}

scrollToBottom();
setInterval(pollMessages, 2000);

function initEchoListeners() {
    if (!window.Echo) {
        setTimeout(initEchoListeners, 100);
        return;
    }

    window.Echo.private('room.{{ $room->id }}')
        .listen('.MessageSent', (e) => showMessage(e));

    window.Echo.channel('presence')
        .listen('.UserPresenceUpdated', (e) => {
            document.querySelectorAll('.status-dot[data-user-id="' + e.user_id + '"]')
                .forEach(dot => dot.classList.toggle('online', e.status === 'online'));
        });
}

initEchoListeners();

// Modal
document.getElementById('modalGroup').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

</body>
</html>