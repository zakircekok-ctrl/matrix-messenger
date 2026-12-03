<?php
require_once __DIR__ . '/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        echo json_encode(['error' => 'Permintaan tidak valid']);
        exit;
    }

    $message = trim($_POST['message'] ?? '');

    if ($message === '' || mb_strlen($message) > 2000) {
        http_response_code(422);
        echo json_encode(['error' => 'Pesan harus 1–2000 karakter']);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO messages (user_id, message) VALUES (?, ?)'
    );
    $stmt->execute([$userId, $message]);

    echo json_encode(['ok' => true]);
    exit;
}

if (isset($_GET['fetch'])) {
    header('Content-Type: application/json');

    $stmt = $pdo->query(
        'SELECT messages.id, users.username, messages.message,
                messages.created_at
         FROM messages
         JOIN users ON users.id = messages.user_id
         ORDER BY messages.id DESC LIMIT 100'
    );

    echo json_encode(array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC)));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Matrix Chat</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="chat-layout">
    <header class="chat-header">
        <h2>MATRIX <span>CHAT</span></h2>
        <div>
            <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a class="logout" href="logout.php">Keluar</a>
        </div>
    </header>

    <main id="messages" class="messages">
        <p class="subtitle">Memuat pesan...</p>
    </main>

    <form id="sendForm" class="send-form">
        <input id="messageInput" name="message"
               placeholder="Tulis pesan..." maxlength="2000" required>
        <button type="submit">KIRIM</button>
    </form>
    <p id="status" class="status"></p>
</div>

<script>
window.MATRIX_CSRF = <?= json_encode($_SESSION['csrf']) ?>;
</script>
<script src="assets/app.js"></script>
</body>
</html>
