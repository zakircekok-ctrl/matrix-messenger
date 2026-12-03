<?php
define('DB_PATH', __DIR__ . '/data/chat.sqlite');
define('APP_NAME', 'Matrix Messenger');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
