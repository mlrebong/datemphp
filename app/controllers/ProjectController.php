<?php
session_start();
require_once '../app/models/Project.php';

class ProjectController {

    private function auth() {
        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: /login");
            exit;
        }
    }

    public function delete($id) {
        $this->auth();
        Project::delete((int)$id);
        header("Location: /dashboard");
        exit;
    }
}
