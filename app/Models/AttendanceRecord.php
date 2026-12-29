
<?php

require_once __DIR__ . '/../Core/Model.php';

class AttendanceRecord extends Model
{
    // Kiểm tra trạng thái điểm danh hợp lệ
    private function validateStatus(string $status): void
    {
        $allowedStatuses = ['present', 'late', 'absent'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException(
                'Invalid attendance status.'
            );
        }
    }

    // 1. Lấy tất cả bản ghi điểm danh
    public function getAll(): array
    {
        $sql = "SELECT * FROM attendance_records
                ORDER BY id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // 2. Tìm bản ghi theo ID
    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM attendance_records
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $record = $stmt->fetch();

        return $record ?: null;
    }

    // 3. Tạo bản ghi điểm danh
    public function create(array $data): int
    {
        foreach (['student_id', 'class_session_id', 'status'] as $key) {
            if (!isset($data[$key])) {
                throw new InvalidArgumentException(
                    "Missing required field: {$key}"
                );
            }
        }

        $this->validateStatus($data['status']);

        $sql = "INSERT INTO attendance_records
                (
                    student_id,
                    class_session_id,
                    attendance_method_id,
                    status,
                    checked_in_at
                )
                VALUES
                (
                    :student_id,
                    :class_session_id,
                    :attendance_method_id,
                    :status,
                    :checked_in_at
                )";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'student_id' => $data['student_id'],
            'class_session_id' => $data['class_session_id'],
            'attendance_method_id' => $data['attendance_method_id'] ?? null,
            'status' => $data['status'],
            'checked_in_at' => $data['checked_in_at'] ?? null
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // 4. Cập nhật bản ghi điểm danh
    public function update(int $id, array $data): bool
    {
        $this->validateStatus($data['status']);

        $sql = "UPDATE attendance_records
                SET
                    attendance_method_id = :attendance_method_id,
                    status = :status,
                    checked_in_at = :checked_in_at
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'attendance_method_id' => $data['attendance_method_id'] ?? null,
            'status' => $data['status'],
            'checked_in_at' => $data['checked_in_at'] ?? null,
            'id' => $id
        ]);
    }

    // 5. Xóa bản ghi điểm danh
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM attendance_records
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
