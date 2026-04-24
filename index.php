<?php
// index.php - Front Controller (Router)

session_start();

// Load konfigurasi
require_once 'config/database.php';

// Ambil parameter URL
$page   = isset($_GET['page'])   ? $_GET['page']   : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// ─── Routing Auth (tidak perlu login) ───────────────────────────────────────
if ($page === 'auth') {
    require_once 'app/controllers/AuthController.php';
    $ctrl = new AuthController();
    if (method_exists($ctrl, $action)) {
        $ctrl->$action();
    }
    exit;
}

// ─── Proteksi: semua halaman lain wajib login ────────────────────────────────
if (!isset($_SESSION['user'])) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu.';
    header('Location: index.php?page=auth&action=login');
    exit;
}

// ─── Routing utama ───────────────────────────────────────────────────────────
switch ($page) {
    case 'kategori':
        require_once 'app/controllers/KategoriController.php';
        $ctrl = new KategoriController();
        break;
    case 'produk':
        require_once 'app/controllers/ProdukController.php';
        $ctrl = new ProdukController();
        break;
    case 'supplier':
        require_once 'app/controllers/SupplierController.php';
        $ctrl = new SupplierController();
        break;
    case 'transaksi':
        require_once 'app/controllers/TransaksiController.php';
        $ctrl = new TransaksiController();
        break;
    default:
        require_once 'app/controllers/HomeController.php';
        $ctrl = new HomeController();
        $action = 'index';
        break;
}

// Jalankan action yang diminta
if (method_exists($ctrl, $action)) {
    $ctrl->$action();
} else {
    http_response_code(404);
    echo "<h2>404 - Halaman tidak ditemukan</h2>";
}
