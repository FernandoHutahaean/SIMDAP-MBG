<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['login']) || $_SESSION['login'] !== true) {
    $is_ajax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
        || (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/ajax/') !== false);

    if ($is_ajax) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized. Silakan login terlebih dahulu.']);
        exit;
    }

    header("Location: /SIMDAP-MBG/auth/login.php");
    exit;
}
