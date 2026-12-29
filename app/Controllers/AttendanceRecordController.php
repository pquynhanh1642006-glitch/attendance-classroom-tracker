
<?php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/AttendanceRecord.php';

class AttendanceRecordController extends Controller
{
    private $attendanceModel;

    public function __construct()
    {
        $this->attendanceModel = new AttendanceRecord();
    }

    // Hiển thị danh sách điểm danh
    public function index()
    {
        $records = $this->attendanceModel->getAll();

        $this->view('attendance_records/index', [
    'records' => $records,
    'csrf_token' => $this->csrfToken()
]);
    }

    // Hiển thị form thêm điểm danh
   public function create()
{
    $this->view('attendance_records/create', [
        'csrf_token' => $this->csrfToken()
    ]);
}

    // Lưu bản ghi điểm danh
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        $this->verifyCsrfToken();

        try {
            $data = $this->getFormData();

            $this->attendanceModel->create($data);

            $this->redirect('Attendance record created successfully.');
        } catch (InvalidArgumentException $e) {
            $this->redirect($e->getMessage());
        } catch (PDOException $e) {
            $this->redirect(
                'Cannot create attendance record. Check duplicate data and related records.'
            );
        }
    }

    // Hiển thị form chỉnh sửa
    public function edit()
    {
        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid attendance ID.');
        }

        $record = $this->attendanceModel->getById($id);

        if (!$record) {
            http_response_code(404);
            exit('Attendance record not found.');
        }

       $this->view('attendance_records/edit', [
    'record' => $record,
    'csrf_token' => $this->csrfToken()
]);
    }

    // Cập nhật bản ghi điểm danh
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        $this->verifyCsrfToken();

        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid attendance ID.');
        }

        try {
            $record = $this->attendanceModel->getById($id);

            if (!$record) {
                http_response_code(404);
                exit('Attendance record not found.');
            }

            $data = $this->getFormData();

            $this->attendanceModel->update($id, $data);

            $this->redirect('Attendance record updated successfully.');
        } catch (InvalidArgumentException $e) {
            $this->redirect($e->getMessage());
        } catch (PDOException $e) {
            $this->redirect('Cannot update attendance record.');
        }
    }

    // Xóa bản ghi điểm danh
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        $this->verifyCsrfToken();

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid attendance ID.');
        }

        try {
            $deleted = $this->attendanceModel->delete($id);

            $message = $deleted
                ? 'Attendance record deleted successfully.'
                : 'Attendance record not found.';

            $this->redirect($message);
        } catch (PDOException $e) {
            $this->redirect('Cannot delete attendance record.');
        }
    }

    // Kiểm tra và lấy dữ liệu từ form
    private function getFormData()
    {
        $studentId = filter_var(
            $_POST['student_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $sessionId = filter_var(
            $_POST['class_session_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $methodRaw = trim($_POST['attendance_method_id'] ?? '');

        $methodId = $methodRaw === ''
            ? null
            : filter_var($methodRaw, FILTER_VALIDATE_INT);

        $status = $_POST['status'] ?? '';

        if (!$studentId || $studentId < 1 ||
            !$sessionId || $sessionId < 1) {
            throw new InvalidArgumentException(
                'Student ID and Class Session ID must be valid.'
            );
        }

        if ($methodRaw !== '' && (!$methodId || $methodId < 1)) {
            throw new InvalidArgumentException(
                'Invalid attendance method ID.'
            );
        }

        if (!in_array($status, ['present', 'late', 'absent'], true)) {
            throw new InvalidArgumentException(
                'Invalid attendance status.'
            );
        }

        $checkedAt = null;

        if ($status !== 'absent') {
            $checkedAt = trim($_POST['checked_in_at'] ?? '');

            if ($checkedAt === '') {
                $checkedAt = date('Y-m-d H:i:s');
            } else {
                $checkedAt = str_replace('T', ' ', $checkedAt);

                if (strlen($checkedAt) === 16) {
                    $checkedAt .= ':00';
                }
            }
        }

        return [
            'student_id' => $studentId,
            'class_session_id' => $sessionId,
            'attendance_method_id' => $methodId,
            'status' => $status,
            'checked_in_at' => $checkedAt
        ];
    }

    // Chuyển về trang danh sách
    private function redirect($message)
    {
        header(
            'Location: ?route=attendance&message=' .
            urlencode($message)
        );

        exit;
    }
}
