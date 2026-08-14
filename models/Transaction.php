<?php
require_once BASE_PATH . "/core/Model.php";

class Transaction extends Model {

    public function getByUser($uid) {
        return $this->conn->query(
            "SELECT t.*, w.name AS wallet
             FROM transactions t
             JOIN wallets w ON t.wallet_id = w.id
             WHERE t.user_id = $uid
             ORDER BY t.date DESC"
        );
    }

    public function create($data) {
        $user_id = (int)$data['user_id'];
        $wallet_id = (int)$data['wallet_id'];
        $type = $data['type'];
        $amount = (int)$data['amount'];
        $note = $this->conn->real_escape_string($data['note']);
        $date = $data['date'];

        $this->conn->query(
            "INSERT INTO transactions
            (user_id, wallet_id, type, amount, note, date)
            VALUES
            ($user_id, $wallet_id, '$type', $amount, '$note', '$date')"
        );

        $op = $type === 'income' ? '+' : '-';
        $this->conn->query(
            "UPDATE wallets SET balance = balance $op $amount WHERE id = $wallet_id"
        );
    }

    public function totalByType($user_id, $type) {
        $result = $this->conn->query(
            "SELECT SUM(amount) AS total
             FROM transactions
             WHERE user_id = $user_id AND type = '$type'"
        );
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}
