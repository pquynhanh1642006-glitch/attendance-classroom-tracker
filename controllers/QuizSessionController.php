<?php
require_once __DIR__ . '/../models/QuizSession.php';

class QuizSessionController {
    private QuizSession $model;

    public function __construct(PDO $pdo) {
        $this->model = new QuizSession($pdo);
    }

    private function validate(array $input): array {
        $errors = [];
        if (empty($input['title'])) {
            $errors[] = 'Tiêu đề bài kiểm tra không được để trống.';
        }
        $maxScore = (float)($input['max_score'] ?? 0);
        if ($maxScore <= 0 || $maxScore > 100) {
            $errors[] = 'Điểm tối đa phải lớn hơn 0 và nhỏ hơn hoặc bằng 100.';
        }
        $start = strtotime($input['start_time'] ?? '');
        $end   = strtotime($input['end_time'] ?? '');
        if (!$start || !$end || $end <= $start) {
            $errors[] = 'Thời gian kết thúc phải sau thời gian bắt đầu.';
        }
        return $errors;
    }

    public function handle(): void {
        $action = $_GET['action'] ?? 'index';
        $errors = [];
        $editItem = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'class_session_id' => (int)($_POST['class_session_id'] ?? 0),
                'title'            => trim($_POST['title'] ?? ''),
                'description'      => trim($_POST['description'] ?? ''),
                'max_score'        => (float)($_POST['max_score'] ?? 0),
                'start_time'       => $_POST['start_time'] ?? '',
                'end_time'         => $_POST['end_time'] ?? '',
            ];

            $errors = $this->validate($data);

            if (empty($errors)) {
                if ($action === 'update' && !empty($_POST['id'])) {
                    $this->model->update((int)$_POST['id'], $data);
                } else {
                    $this->model->create($data);
                }
                header('Location: index.php');
                exit;
            }
        }

        if ($action === 'delete' && !empty($_GET['id'])) {
            $this->model->delete((int)$_GET['id']);
            header('Location: index.php');
            exit;
        }

        if ($action === 'edit' && !empty($_GET['id'])) {
            $editItem = $this->model->find((int)$_GET['id']);
        }

        $quizzes = $this->model->getAll();
        $sessions = $this->model->getClassSessions();
        require __DIR__ . '/../views/quiz_sessions/index.php';
    }
}
