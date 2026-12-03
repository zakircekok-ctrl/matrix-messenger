<?php
require_once __DIR__ . '/auth.php';

if (isset($_SESSION['user_id'])) {
    header('Location: chat.php');
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Matrix Messenger</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="auth-box">
    <h1> MATRIX <span>MESSENGER</span></h1>
    <p class="subtitle">Secure personal messaging</p>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <h2>Masuk</h2>
        <input name="username" placeholder="Username" required minlength="3">
        <input name="password" type="password" placeholder="Password" required>
        <button name="action" value="login">LOGIN</button>
    </form>

    <div class="separator">ATAU BUAT AKUN BARU</div>

    <form method="POST">
        <input name="username" placeholder="Username baru" required minlength="3" maxlength="30">
        <input name="password" type="password" placeholder="Password minimal 8 karakter" required minlength="8">
        <button name="action" value="register">DAFTAR</button>
    </form>
</main>
</body>
</html>
