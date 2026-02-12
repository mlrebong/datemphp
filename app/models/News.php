<?php
require_once '../db.php';

class News {

    private static function uploadFile($file) {
        if (empty($file['name'])) return null;

        $uploadDir = "../uploads/news/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . basename($file['name']);
        $target = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            die("Upload failed");
        }

        return $fileName;
    }

    public static function create($data, $file) {
        global $conn;

        $fileName = self::uploadFile($file);

        $stmt = $conn->prepare("
            INSERT INTO news (title, description, file)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("sss",
            $data['title'],
            $data['description'],
            $fileName
        );
        $stmt->execute();
    }

    public static function update($id, $data, $file) {
        global $conn;

        $stmt = $conn->prepare("SELECT file FROM news WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $old = $stmt->get_result()->fetch_assoc();

        $fileName = $old['file'];

        if (!empty($file['name'])) {
            $fileName = self::uploadFile($file);

            if ($old['file']) {
                $oldPath = "../uploads/news/" . $old['file'];
                if (file_exists($oldPath)) unlink($oldPath);
            }
        }

        if ($fileName) {
            $stmt = $conn->prepare("
                UPDATE news
                SET title=?, description=?, event_date=?, file=?
                WHERE id=?
            ");
            $stmt->bind_param("ssssi",
                $data['title'],
                $data['description'],
                $data['event_date'],
                $fileName,
                $id
            );
        } else {
            $stmt = $conn->prepare("
                UPDATE news
                SET title=?, description=?, event_date=?
                WHERE id=?
            ");
            $stmt->bind_param("sssi",
                $data['title'],
                $data['description'],
                $data['event_date'],
                $id
            );
        }

        $stmt->execute();
    }

    public static function delete($id) {
        global $conn;

        $stmt = $conn->prepare("SELECT file FROM news WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if ($row && $row['file']) {
            $path = "../uploads/news/" . $row['file'];
            if (file_exists($path)) unlink($path);
        }

        $del = $conn->prepare("DELETE FROM news WHERE id=?");
        $del->bind_param("i", $id);
        $del->execute();
    }
}
