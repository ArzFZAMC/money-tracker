<?php
require_once "config/database.php";

class Model {
    protected $conn;
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
}
