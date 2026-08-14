<?php
require_once "core/Controller.php";
require_once "models/Wallet.php";
require_once "models/Transaction.php";
require_once "models/Target.php";
require_once BASE_PATH . "/core/Helper.php";

class DashboardController extends Controller {

    public function index() {

        // WAJIB: session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // CEK LOGIN
        if (!isset($_SESSION['uid'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $uid = $_SESSION['uid'];

        $walletModel = new Wallet();
        $trxModel    = new Transaction();
        $targetModel = new Target();

        // DATA DASHBOARD
        $data = [
            'wallets'      => $walletModel->getByUser($uid),
            'totalBalance' => (int) $walletModel->totalBalance($uid),
            'income'       => (int) $trxModel->totalByType($uid, 'income'),
            'expense'      => (int) $trxModel->totalByType($uid, 'expense'),
            'target'       => $targetModel->getActive($uid)
        ];

        // RENDER VIEW
        $this->view("dashboard/index", $data);
    }
}
