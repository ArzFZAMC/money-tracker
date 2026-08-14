<?php
require_once BASE_PATH . "/core/Controller.php";
require_once BASE_PATH . "/models/Wallet.php";
require_once BASE_PATH . "/core/Helper.php";

class WalletController extends Controller {

    public function index() {
        if (!isset($_SESSION['uid'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $wallet = new Wallet();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $wallet->create(
                $_SESSION['uid'],
                $_POST['name'],
                $_POST['balance']
            );
            header("Location: index.php?page=wallet");
            exit;
        }
        if (isset($_GET['delete'])) {
            $wallet->delete($_GET['delete'], $_SESSION['uid']);
            header("Location: index.php?page=wallet");
            exit;
            }

        $this->view("wallet/index", [
            'wallets' => $wallet->getByUser($_SESSION['uid'])
        ]);
    }
}
