<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'includes/db_connect.php';
$back_url = ($_SESSION['role'] === 'psychologist') ? 'psychologist_dashboard.php' : 'psychologists.php';
if (!isset($_SESSION['user_id']) || !isset($_GET['user_id'])) {
    header("Location: schedule.php");
    exit();
}

$other_user_id = (int)$_GET['user_id'];
$psych_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
$stmt->execute([$other_user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чат з <?= htmlspecialchars($user['full_name']) ?></title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; }
        body { font-family: -apple-system, sans-serif; background: var(--bg); margin: 0; padding-bottom: 80px; }

        /* Хедер з кнопкою Назад */
        .chat-header {
            background: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            z-index: 100;
        }
        .btn-back {
            text-decoration: none;
            color: var(--accent);
            display: flex;
            align-items: center;
            margin-right: auto;
        }
        .header-title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-weight: bold;
        }

        #chat-box { padding: 15px; display: flex; flex-direction: column; gap: 10px; min-height: 70vh; }
        .msg { padding: 12px; border-radius: 15px; max-width: 80%; font-size: 0.9rem; }
        .my-msg { align-self: flex-end; background: var(--accent); color: white; }
        .other-msg { align-self: flex-start; background: #eee; }

        .input-area { position: fixed; bottom: 0; width: 100%; display: flex; padding: 10px; background: white; box-sizing: border-box; border-top: 1px solid #eee; }
        input { flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 20px; outline: none; }
        button { background: var(--accent); color: white; border: none; padding: 10px 20px; border-radius: 20px; margin-left: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="chat-header">
    <a href="<?= $back_url ?>" class="btn-back">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
    </a>
    <span class="header-title"><?= htmlspecialchars($user['full_name']) ?></span>
</div>

<div id="chat-box"></div>

<div class="input-area">
    <input type="text" id="msg-input" placeholder="Напишіть повідомлення...">
    <button onclick="sendMessage()">Надіслати</button>
</div>

<script>
const other_id = <?= $other_user_id ?>;

function loadMessages() {
    fetch(`api/get_messages.php?user_id=${other_id}`)
        .then(res => res.json())
        .then(data => {
            const box = document.getElementById('chat-box');
            box.innerHTML = '';
            data.forEach(m => {
                const div = document.createElement('div');
                div.className = 'msg ' + (m.sender_id == <?= $psych_id ?> ? 'my-msg' : 'other-msg');
                div.innerText = m.message;
                box.appendChild(div);
            });
            window.scrollTo(0, document.body.scrollHeight);
        });
}

function sendMessage() {
    const input = document.getElementById('msg-input');
    if(!input.value.trim()) return;

    fetch('api/send_message.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `receiver_id=${other_id}&message=${encodeURIComponent(input.value)}`
    }).then(() => {
        input.value = '';
        loadMessages();
    });
}

setInterval(loadMessages, 3000);
loadMessages();
</script>
</body>
</html>