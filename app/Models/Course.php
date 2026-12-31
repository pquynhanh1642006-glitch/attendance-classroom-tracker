<?php

require_once __DIR__ . '/../Core/Model.php';

class Course extends Model
{
    public function getAll()
    {
        return $this->pdo->query(
            "SELECT c.*, u.full_name AS lecturer_name
             FROM courses c
             JOIN users u ON c.lecturer_id = u.id
             ORDER BY c.id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM courses WHERE id = ?"
        );

        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByCode($code)
    {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM courses WHERE course_code = ?"
        );

        $stmt->execute([$code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($code, $name, $lecturer, $description)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO courses
             (course_code, course_name, lecturer_id, description)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $code, $name, $lecturer, $description
        ]);
    }

    public function update($id, $code, $name, $lecturer, $description)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE courses
             SET course_code = ?, course_name = ?,
                 lecturer_id = ?, description = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $code, $name, $lecturer, $description, $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM courses WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->rowCount() === 1;
    }

    public function search($keyword)
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.*, u.full_name AS lecturer_name
             FROM courses c
             JOIN users u ON c.lecturer_id = u.id
             WHERE c.course_code LIKE ?
                OR c.course_name LIKE ?
                OR u.full_name LIKE ?"
        );

        $term = "%$keyword%";

        $stmt->execute([$term, $term, $term]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}