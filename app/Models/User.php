<?php

require_once __DIR__ . '/../Core/Model.php';

class User extends Model
{
    public function getAll()
    {
        return $this->pdo->query(
            "SELECT id, full_name, email, role, created_at
             FROM users ORDER BY id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, full_name, email, role, created_at
             FROM users WHERE id = ?"
        );

        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, full_name, email, role
             FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findForLogin($email)
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, password_hash, role
             FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $email, $password, $role)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users
             (full_name, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $role
        ]);
    }

    public function update($id, $name, $email, $role)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE users
             SET full_name = ?, email = ?, role = ?
             WHERE id = ?"
        );

        return $stmt->execute([$name, $email, $role, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM users
             WHERE id = ? AND role <> 'admin'"
        );

        $stmt->execute([$id]);

        return $stmt->rowCount() === 1;
    }

    public function search($keyword)
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, full_name, email, role, created_at
             FROM users
             WHERE full_name LIKE ? OR email LIKE ?
             ORDER BY id DESC"
        );

        $stmt->execute(["%$keyword%", "%$keyword%"]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function lecturers()
    {
        return $this->pdo->query(
            "SELECT id, full_name FROM users
             WHERE role = 'lecturer'
             ORDER BY full_name"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hasCourses($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM courses WHERE lecturer_id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }
}