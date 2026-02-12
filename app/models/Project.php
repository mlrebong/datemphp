<?php

require_once '../db.php';

class Project
{

    public static function create($data)
    {
        global $conn;

        /* IMAGE UPLOAD */
        $imageName = time() . "_" . basename($data['image']['name']);
        move_uploaded_file(
            $data['image']['tmp_name'],
            "../uploads/projects/" . $imageName
        );

        $stmt = $conn->prepare("
            INSERT INTO projects (name, description, location, category, image)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssss",
            $data['name'],
            $data['description'],
            $data['location'],
            $data['category'],
            $imageName
        );

        $stmt->execute();
    }

    public static function delete($id)
    {
        global $conn;

        /* GET IMAGE */
        $stmt = $conn->prepare("SELECT image FROM projects WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if ($row) {
            $imagePath = "../uploads/projects/" . $row['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }

            $del = $conn->prepare("DELETE FROM projects WHERE id = ?");
            $del->bind_param("i", $id);
            $del->execute();
        }
    }
}
