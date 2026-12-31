<?php
class QuizSession {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        $sql = "SELECT q.*, c.title AS session_title
                FROM quiz_sessions q
                JOIN class_sessions c ON q.class_session_id = c.id
                ORDER BY q.id DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getClassSessions(): array {
        return $this->pdo->query("SELECT id, title FROM class_sessions ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM quiz_sessions WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO quiz_sessions (class_session_id, title, description, max_score, start_time, end_time)
                VALUES (?, ?, ?, ?, ?, ?)";
        return $this->pdo->prepare($sql)->execute([
            $data['class_session_id'],
            $data['title'],
            $data['description'],
            $data['max_score'],
            $data['start_time'],
            $data['end_time'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE quiz_sessions
                SET class_session_id = ?, title = ?, description = ?, max_score = ?, start_time = ?, end_time = ?
                WHERE id = ?";
        return $this->pdo->prepare($sql)->execute([
            $data['class_session_id'],
            $data['title'],
            $data['description'],
            $data['max_score'],
            $data['start_time'],
            $data['end_time'],
            $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM quiz_sessions WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
