<?php
require_once BASE_PATH . "/core/Model.php";

class Wallet extends Model {

    public function getByUser($user_id) {
        $user_id = (int)$user_id;
        return $this->conn->query(
            "SELECT * FROM wallets WHERE user_id = $user_id"
        );
    }

    public function create($user_id, $name, $balance) {
        $user_id = (int)$user_id;
        $name = $this->conn->real_escape_string($name);
        $balance = (int)$balance;

        return $this->conn->query(
            "INSERT INTO wallets (user_id, name, balance)
             VALUES ($user_id, '$name', $balance)"
        );
    }

    public function totalBalance($user_id) {
        $result = $this->conn->query(
            "SELECT SUM(balance) AS total FROM wallets WHERE user_id = $user_id"
        );
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    public function delete($id, $user_id) {
    $id = (int)$id;
    $user_id = (int)$user_id;

    return $this->conn->query(
        "DELETE FROM wallets WHERE id=$id AND user_id=$user_id"
    );
}

}
