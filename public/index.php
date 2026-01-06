<?php
// ====================================================
// FILE UTAMA - HANYA SATU session_start() DI SINI
// ====================================================

// Cek jika session belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set base URL
define('BASEURL', 'http://localhost/zoo-management/public');

// Include konfigurasi database
require_once '../app/config/database.php';

// Auto load classes
spl_autoload_register(function($class) {
    $paths = [
        '../app/core/' . $class . '.php',
        '../app/controllers/' . $class . '.php',
        '../app/models/' . $class . '.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
    
    // Jika class tidak ditemukan
    die("Class '$class' tidak ditemukan!");
});

// Routing sederhana
$url = $_GET['url'] ?? 'dashboard';
$url = rtrim($url, '/');
$urlParts = explode('/', $url);

$controllerName = ucfirst($urlParts[0]) . 'Controller';
$method = $urlParts[1] ?? 'index';
$params = array_slice($urlParts, 2);

// Load controller
$controllerFile = '../app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    // Buat instance controller
    $controller = new $controllerName();
    
    // Panggil method
    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        showError("Method '$method' tidak ditemukan");
    }
} else {
    showError("Halaman '$controllerName' tidak ditemukan");
}

// Fungsi untuk menampilkan error
function showError($message) {
    http_response_code(404);
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Error - Sistem Kebun Binatang</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <div class="alert alert-danger">
                <h4><i class="bi bi-exclamation-triangle"></i> ' . $message . '</h4>
                <a href="' . BASEURL . '/dashboard" class="btn btn-primary mt-3">
                    <i class="bi bi-house"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </body>
    </html>';
    exit;
}
?>