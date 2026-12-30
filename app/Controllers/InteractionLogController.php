<?php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/InteractionLog.php';

class InteractionLogController extends Controller
{
    private $interactionLogModel;

    public function __construct()
    {
        $this->interactionLogModel = new InteractionLog();
    }

    // 1. Hiển thị danh sách tương tác và tổng điểm
    public function index(): void
    {
        $logs = $this->interactionLogModel->getAll();

        $totals = $this->interactionLogModel->getTotalsByStudent();

        $this->view('interaction_logs/index', [
            'logs' => $logs,
            'totals' => $totals,
            'csrf_token' => $this->csrfToken()
        ]);
    }

    // 2. Hiển thị form thêm tương tác
    public function create(): void
    {
        $this->view('interaction_logs/create', [
            'csrf_token' => $this->csrfToken()
        ]);
    }

    // 3. Lưu tương tác mới
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $this->verifyCsrfToken();

        try {
            $data = $this->getFormData();

            $this->interactionLogModel->create($data);

            $this->redirect(
                'Interaction log created successfully.'
            );

        } catch (InvalidArgumentException $e) {
            $this->redirect($e->getMessage());

        } catch (PDOException $e) {
            $this->redirect(
                'Cannot create interaction log. Check student and class session records.'
            );
        }
    }

    // 4. Hiển thị form chỉnh sửa
    public function edit(): void
    {
        $id = $this->filterIntegerInput(
            $_GET['id'] ?? null
        );

        if ($id === false || $id < 1) {
            http_response_code(400);
            exit('Invalid interaction log ID.');
        }

        $record = $this->interactionLogModel->getById($id);

        if (!$record) {
            http_response_code(404);
            exit('Interaction log not found.');
        }

        $this->view('interaction_logs/edit', [
            'record' => $record,
            'csrf_token' => $this->csrfToken()
        ]);
    }

    // 5. Cập nhật tương tác
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $this->verifyCsrfToken();

        $id = $this->filterIntegerInput(
            $_GET['id'] ?? null
        );

        if ($id === false || $id < 1) {
            http_response_code(400);
            exit('Invalid interaction log ID.');
        }

        try {
            $record = $this->interactionLogModel->getById($id);

            if (!$record) {
                http_response_code(404);
                exit('Interaction log not found.');
            }

            $data = $this->getFormData();

            $this->interactionLogModel->update($id, $data);

            $this->redirect(
                'Interaction log updated successfully.'
            );

        } catch (InvalidArgumentException $e) {
            $this->redirect($e->getMessage());

        } catch (PDOException $e) {
            $this->redirect(
                'Cannot update interaction log.'
            );
        }
    }

    // 6. Xóa tương tác
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $this->verifyCsrfToken();

        $id = $this->filterIntegerInput(
            $_POST['id'] ?? null
        );

        if ($id === false || $id < 1) {
            http_response_code(400);
            exit('Invalid interaction log ID.');
        }

        try {
            $deleted = $this->interactionLogModel->delete($id);

            $message = $deleted
                ? 'Interaction log deleted successfully.'
                : 'Interaction log not found.';

            $this->redirect($message);

        } catch (PDOException $e) {
            $this->redirect(
                'Cannot delete interaction log.'
            );
        }
    }

    // 7. Kiểm tra và lấy dữ liệu từ form
    private function getFormData(): array
    {
        $studentId = $this->filterIntegerInput(
            $_POST['student_id'] ?? null
        );

        $classSessionId = $this->filterIntegerInput(
            $_POST['class_session_id'] ?? null
        );

        $interactionType = $_POST['interaction_type'] ?? '';

        $points = $this->filterIntegerInput(
            $_POST['points'] ?? null
        );

        // Kiểm tra ID sinh viên và buổi học
        if (
            $studentId === false ||
            $studentId < 1 ||
            $classSessionId === false ||
            $classSessionId < 1
        ) {
            throw new InvalidArgumentException(
                'Student ID and Class Session ID must be valid positive integers.'
            );
        }

        // Kiểm tra loại tương tác
        $allowedTypes = [
            'question',
            'answer',
            'discussion'
        ];

        if (
            !is_string($interactionType) ||
            !in_array($interactionType, $allowedTypes, true)
        ) {
            throw new InvalidArgumentException(
                'Invalid interaction type.'
            );
        }

        // Kiểm tra điểm tương tác
        if (
            $points === false ||
            $points < 0 ||
            $points > 4294967295
        ) {
            throw new InvalidArgumentException(
                'Points must be a non-negative integer.'
            );
        }

        return [
            'student_id' => $studentId,
            'class_session_id' => $classSessionId,
            'interaction_type' => $interactionType,
            'points' => $points
        ];
    }

    private function filterIntegerInput($value)
    {
        if (!is_string($value) && !is_int($value)) {
            return false;
        }

        return filter_var(
            $value,
            FILTER_VALIDATE_INT
        );
    }

    // 8. Chuyển về trang danh sách
    private function redirect(string $message): void
    {
        header(
            'Location: ?route=interaction-logs&message=' .
            urlencode($message)
        );

        exit;
    }
}
