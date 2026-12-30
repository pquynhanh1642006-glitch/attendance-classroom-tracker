<?php

require_once __DIR__ . '/../Core/Model.php';

class InteractionLog extends Model
{
    // Các loại tương tác được phép
    private const ALLOWED_TYPES = [
        'question',
        'answer',
        'discussion'
    ];

    // Kiểm tra các trường bắt buộc
    private function validateRequiredFields(array $data): void
    {
        $requiredFields = [
            'student_id',
            'class_session_id',
            'interaction_type',
            'points'
        ];

        foreach ($requiredFields as $field) {
            if (
                !array_key_exists($field, $data) ||
                $data[$field] === null ||
                $data[$field] === ''
            ) {
                throw new InvalidArgumentException(
                    "Missing required field: {$field}"
                );
            }
        }
    }

    // Kiểm tra ID phải là số nguyên dương
    private function validatePositiveInteger(
        $value,
        string $field
    ): int {
        $validated = filter_var(
            $value,
            FILTER_VALIDATE_INT
        );

        if ($validated === false || $validated < 1) {
            throw new InvalidArgumentException(
                "{$field} must be a positive integer."
            );
        }

        return (int) $validated;
    }

    // Kiểm tra điểm tương tác phải là số nguyên không âm
    private function validatePoints($value): int
    {
        $validated = filter_var(
            $value,
            FILTER_VALIDATE_INT
        );

        if (
            $validated === false ||
            $validated < 0 ||
            $validated > 4294967295
        ) {
            throw new InvalidArgumentException(
                'Points must be a non-negative integer.'
            );
        }

        return (int) $validated;
    }

    // Kiểm tra loại tương tác hợp lệ
    private function validateInteractionType($type): string
    {
        if (
            !is_string($type) ||
            !in_array($type, self::ALLOWED_TYPES, true)
        ) {
            throw new InvalidArgumentException(
                'Invalid interaction type.'
            );
        }

        return $type;
    }

    // 1. Lấy toàn bộ lịch sử tương tác
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM interaction_logs
                ORDER BY created_at DESC, id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // 2. Tìm một tương tác theo ID
    public function getById(int $id): ?array
    {
        if ($id < 1) {
            throw new InvalidArgumentException(
                'ID must be a positive integer.'
            );
        }

        $sql = "SELECT *
                FROM interaction_logs
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $record = $stmt->fetch();

        return $record ?: null;
    }

    // 3. Tạo bản ghi tương tác mới
    public function create(array $data): int
    {
        $this->validateRequiredFields($data);

        $studentId = $this->validatePositiveInteger(
            $data['student_id'],
            'student_id'
        );

        $classSessionId = $this->validatePositiveInteger(
            $data['class_session_id'],
            'class_session_id'
        );

        $interactionType = $this->validateInteractionType(
            $data['interaction_type']
        );

        $points = $this->validatePoints(
            $data['points']
        );

        $sql = "INSERT INTO interaction_logs
                (
                    student_id,
                    class_session_id,
                    interaction_type,
                    points
                )
                VALUES
                (
                    :student_id,
                    :class_session_id,
                    :interaction_type,
                    :points
                )";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'student_id' => $studentId,
            'class_session_id' => $classSessionId,
            'interaction_type' => $interactionType,
            'points' => $points
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // 4. Cập nhật bản ghi tương tác
    public function update(int $id, array $data): bool
    {
        if ($id < 1) {
            throw new InvalidArgumentException(
                'ID must be a positive integer.'
            );
        }

        $this->validateRequiredFields($data);

        $studentId = $this->validatePositiveInteger(
            $data['student_id'],
            'student_id'
        );

        $classSessionId = $this->validatePositiveInteger(
            $data['class_session_id'],
            'class_session_id'
        );

        $interactionType = $this->validateInteractionType(
            $data['interaction_type']
        );

        $points = $this->validatePoints(
            $data['points']
        );

        $sql = "UPDATE interaction_logs
                SET
                    student_id = :student_id,
                    class_session_id = :class_session_id,
                    interaction_type = :interaction_type,
                    points = :points
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'student_id' => $studentId,
            'class_session_id' => $classSessionId,
            'interaction_type' => $interactionType,
            'points' => $points,
            'id' => $id
        ]);
    }

    // 5. Xóa bản ghi tương tác
    public function delete(int $id): bool
    {
        if ($id < 1) {
            throw new InvalidArgumentException(
                'ID must be a positive integer.'
            );
        }

        $sql = "DELETE FROM interaction_logs
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    // 6. Tổng hợp điểm tương tác theo sinh viên
    public function getTotalsByStudent(): array
    {
        $sql = "SELECT
                    student_id,
                    SUM(points) AS total_points,
                    COUNT(*) AS total_interactions
                FROM interaction_logs
                GROUP BY student_id
                ORDER BY total_points DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }
}