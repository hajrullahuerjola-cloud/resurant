
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') .
        '">';
}

function verify_csrf() {
    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            csrf_token(),
            $_POST['csrf_token']
        )
    ) {
        http_response_code(403);
        exit("Kërkesë e pavlefshme!");
    }
}
?>
