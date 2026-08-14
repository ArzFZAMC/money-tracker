<?php
require_once "core/Controller.php";
require_once "models/User.php";
require_once BASE_PATH . "/core/Helper.php";

class AuthController extends Controller {

    public function login() {
        if (isset($_POST['login'])) {
            $user = (new User)->findByEmail($_POST['email']);
            if ($user && password_verify($_POST['password'], $user['password'])) {
                $_SESSION['uid'] = $user['id'];
                redirect("index.php?page=dashboard");
            }
        }
        $this->view("auth/login");
    }

    public function register() {
        if (isset($_POST['register'])) {
            (new User)->create(
                $_POST['name'],
                $_POST['email'],
                password_hash($_POST['password'], PASSWORD_DEFAULT)
            );
            redirect("index.php?page=login");
        }
        $this->view("auth/register");
    }

    public function logout() {
        session_destroy();
        redirect("index.php?page=login");
    }
}
