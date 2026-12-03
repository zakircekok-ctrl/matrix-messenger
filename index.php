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
