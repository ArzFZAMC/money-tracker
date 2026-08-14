<?php
require_once "core/Model.php";

class User extends Model {
    public function findByEmail($email) {
        return $this->conn
            ->query("SELECT * FROM users WHERE email='$email'")
            ->fetch_assoc();
    }

    public function create($name, $email, $password) {
        return $this->conn->query(
            "INSERT INTO users VALUES (NULL,'$name','$email','$password',NOW())"
        );
    }
}
