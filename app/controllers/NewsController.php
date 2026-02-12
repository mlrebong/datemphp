<?php
session_start();
require_once '../app/models/News.php';

class NewsController {

    private function auth() {
        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: /login");
            exit;
        }
    }

    public function store() {
        $this->auth();
        News::create($_POST, $_FILES['file']);
        header("Location: /dashboard");
        exit;
    }

    public function update($id) {
        $this->auth();
        News::update((int)$id, $_POST, $_FILES['file']);
        header("Location: /dashboard");
        exit;
    }

    public function delete($id) {
        $this->auth();
        News::delete((int)$id);
        header("Location: /dashboard");
        exit;
    }
}
