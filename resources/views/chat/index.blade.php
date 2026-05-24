<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; display: flex; height: 100vh; overflow: hidden; }

        .sidebar {
            width: 280px;
            background: #4a1515;
            color: white;
            display: flex;
            flex-direction: column;
            height: 100vh;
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

        .user-list { overflow-y: auto; padding: 0 10px; max-height: 200px; }
        .user-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px; border-radius: 8px;
            cursor: pointer; transition: background 0.2s;
            color: white; text-decoration: none;
        }
        .user-item:hover { background: #5c2020; }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; background: #8899aa; flex-shrink: 0; }
        .status-dot.online { background: #4ade80; }

        .group-list { flex: 1; overflow-y: auto; padding: 0 10px; }
        .group-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px; border-radius: 8px;
            cursor: pointer; transition: background 0.2s;
            color: white; text-decoration: none;
        }
        .group-item:hover { background: #5c2020; }
        .group-icon {
            width: 32px; height: 32px; background: #722f37;
            border-radius: 50%; display: flex;
            align-items: center; justify-content: center; font-size: 14px;
            flex-shrink: 0;
        }

        .sidebar-footer { padding: 16px; border-top: 1px solid #5c2020; }
        .btn-group {
            width: 100%; padding: 12px;
            background: #800000; color: white;
            border: none; border-radius: 8px;
            font-size: 14px; font-weight: 600;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-group:hover { background: #722f37; }

        .main {
            flex: 1; background: #faf5f5;
            display: flex; align-items: center; justify-content: center;
        }
        .welcome { text-align: center; color: #888; }
        .welcome .icon { font-size: 60px; margin-bottom: 16px; }
        .welcome h2 { font-size: 22px; color: #333; font-weight: 600; }
        .welcome p { font-size: 14px; margin-top: 8px; }

        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .modal {
            background: white; border-radius: 12px;
            padding: 24px; width: 360px;
            position: relative; z-index: 10000;
        }
        .modal h3 { font-size: 18px; font-weight: bold; margin-bottom: 16px; color: #111; }
        .modal input {
            width: 100%; padding: 10px 12px;
            border: 1px solid #ddd; border-radius: 8px;
            font-size: 14px; margin-bottom: 12px;
            outline: none;
        }
        .modal input:focus { border-color: #800000; }
        .modal-actions { display: flex; gap: 8px; justify-content: flex-end; }
        .btn-cancel {
            padding: 10px 16px; border: 1px solid #ddd;
            background: white; border-radius: 8px; cursor: pointer;
            font-size: 14px;
        }
        .btn-cancel:hover { background: #f5f5f5; }
        .btn-submit {
            padding: 10px 16px; background: #800000;
            color: white; border: none; border-radius: 8px;
            cursor: pointer; font-weight: 600; font-size: 14px;
        }
        .btn-submit:hover { background: #722f37; }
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

    <div class="sidebar-section">CHAT PRIBADI (klik user)</div>
    <div class="user-list">
        @forelse($users as $user)
            @if($user->id !== auth()->id())
            <a href="{{ route('chat.private', $user->id) }}" class="user-item">
                <span class="status-dot {{ $user->status === 'online' ? 'online' : '' }}" data-user-id="{{ $user->id }}"></span>
                <span>{{ $user->name }}</span>
            </a>
            @endif
        @empty
            <p style="color:#8899aa; font-size:13px; padding:10px;">Belum ada user lain.</p>
        @endforelse
    </div>

    <div class="sidebar-section">GROUP CHATS</div>
    <div class="group-list">
        @forelse($groups as $group)
            <a href="{{ route('chat.show', $group) }}" class="group-item">
                <div class="group-icon">#</div>
                <span style="font-size:14px;">{{ $group->name }}</span>
            </a>
        @empty
            <p style="color:#8899aa; font-size:13px; padding:10px;">Belum ada group.</p>
        @endforelse
    </div>

    <div class="sidebar-footer">
        <button class="btn-group" id="btnBuatGroup">+ Buat Group</button>
    </div>
</div>

<!-- MAIN -->
<div class="main">
    <div class="welcome">
        <div class="icon">💬</div>
        <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
        <p>Pilih user untuk mulai chat</p>
    </div>
</div>

<!-- MODAL -->
<div class="modal-overlay" id="modalGroup">
    <div class="modal">
        <h3>Buat Group Chat</h3>
        <form method="POST" action="{{ route('chat.create') }}">
            @csrf
            <input type="text" name="name" placeholder="Nama Group" required>
            <input type="hidden" name="type" value="group">
            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="btnBatal">Batal</button>
                <button type="submit" class="btn-submit">Buat</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('modalGroup');
    const btnBuka = document.getElementById('btnBuatGroup');
    const btnTutup = document.getElementById('btnBatal');

    btnBuka.addEventListener('click', function() {
        modal.style.display = 'flex';
    });

    btnTutup.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    function initEchoListeners() {
        if (!window.Echo) {
            setTimeout(initEchoListeners, 100);
            return;
        }

        window.Echo.channel('presence')
            .listen('.UserPresenceUpdated', (e) => {
                document.querySelectorAll('.status-dot[data-user-id="' + e.user_id + '"]')
                    .forEach(dot => {
                        dot.classList.toggle('online', e.status === 'online');
                    });
            });
    }

    initEchoListeners();
</script>

</body>
</html>