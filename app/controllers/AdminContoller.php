<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../models/Admin.php";

class AdminController {

    private $adminModel;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->adminModel = new Admin($db);
    }

    public function showLogin() {
        require __DIR__ . "/../views/login.php";
    }

    public function login() {

        session_start();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?action=login");
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $admin = $this->adminModel->findByEmail($email);

        if (!$admin || !password_verify($password, $admin['password'])) {
            header("Location: index.php?action=login&error=1");
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $admin['email'];

        header("Location: index.php?action=dashboard");
        exit;
    }

    public function dashboard() {

        session_start();

        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: index.php?action=login");
            exit;
        }

        require __DIR__ . "/../views/admin/dashboard.php";
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
