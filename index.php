<?php
session_start();

// BASE PATH
define('BASE_PATH', __DIR__);

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    case 'login':
        require_once BASE_PATH . "/controllers/AuthController.php";
        (new AuthController())->login();
        break;

    case 'register':
        require_once BASE_PATH . "/controllers/AuthController.php";
        (new AuthController())->register();
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php?page=login");
        exit;

    case 'dashboard':
        require_once BASE_PATH . "/controllers/DashboardController.php";
        (new DashboardController())->index();
        break;

    case 'wallet':
        require_once BASE_PATH . "/controllers/WalletController.php";
        (new WalletController())->index();
        break;

    case 'transaction':
        require_once BASE_PATH . "/controllers/TransactionController.php";
        (new TransactionController())->index();
        break;

    default:
        echo "404 Page Not Found";
}
