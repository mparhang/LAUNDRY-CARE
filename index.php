<?php
session_start();
require_once 'app/config/Database.php';

$page = $_GET['page'] ?? 'login';
$role = $_SESSION['role'] ?? '';

if (!isset($_SESSION['user_id']) && !in_array($page, ['login', 'auth_login'], true)) {
    header("Location: index.php?page=login");
    exit;
}

if ($page === 'laporan' && $role !== 'admin') {
    header("Location: index.php?page=dashboard");
    exit;
}

switch ($page) {
    case 'login':
        require_once 'app/views/auth/login.php';
        break;
    case 'auth_login':
        require_once 'app/controllers/AuthController.php';
        (new AuthController())->login();
        break;
    case 'logout':
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    case 'dashboard':
        require_once 'app/controllers/DashboardController.php';
        (new DashboardController())->index();
        break;
    case 'pelanggan':
        require_once 'app/controllers/PelangganController.php';
        (new PelangganController())->index();
        break;
    case 'transaksi':
        require_once 'app/controllers/TransaksiController.php';
        (new TransaksiController())->create();
        break;
    case 'status':
        require_once 'app/controllers/TransaksiController.php';
        (new TransaksiController())->status();
        break;
    case 'pembayaran':
        require_once 'app/controllers/TransaksiController.php';
        (new TransaksiController())->pembayaran();
        break;
    case 'laporan':
        require_once 'app/controllers/LaporanController.php';
        (new LaporanController())->index();
        break;
    case 'nota' :
         require_once 'app/controllers/TransaksiController.php';
        (new TransaksiController())->nota();
        break;
    default:
        require_once 'app/controllers/DashboardController.php';
        (new DashboardController())->index();
        break;
}