<?php
require_once BASE_PATH . "/core/Controller.php";
require_once BASE_PATH . "/models/Transaction.php";
require_once BASE_PATH . "/models/Wallet.php";
require_once BASE_PATH . "/core/Helper.php";

class TransactionController extends Controller {

    public function index() {
        if (!isset($_SESSION['uid'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $trx = new Transaction();
        $wallet = new Wallet();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $trx->create([
                'user_id'   => $_SESSION['uid'],
                'wallet_id' => $_POST['wallet_id'],
                'type'      => $_POST['type'],
                'amount'    => $_POST['amount'],
                'note'      => $_POST['note'],
                'date'      => $_POST['date']
            ]);

            header("Location: index.php?page=transaction");
            exit;
        }

        $this->view("transaction/index", [
            'transactions' => $trx->getByUser($_SESSION['uid']),
            'wallets'      => $wallet->getByUser($_SESSION['uid'])
        ]);
    }
}
