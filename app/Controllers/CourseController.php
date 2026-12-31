<?php

require_once __DIR__ . '/../Management/bootstrap.php';
require_once __DIR__ . '/../Models/Course.php';
require_once __DIR__ . '/../Models/User.php';

class CourseController
{
    private $model;

    public function __construct()
    {
        requireAdmin();
        $this->model = new Course();
    }

    public function index()
    {
        $module = 'courses';
        $mode = 'list';

        $keyword = is_string($_GET['keyword'] ?? null)
            ? trim($_GET['keyword']) : '';

        $rows = $keyword === ''
            ? $this->model->getAll()
            : $this->model->search($keyword);

        require __DIR__ . '/../Views/management/page.php';
    }

    public function create()
    {
        $module = 'courses';
        $mode = 'create';
        $record = [];
        $lecturers = (new User())->lecturers();

        require __DIR__ . '/../Views/management/page.php';
    }

    public function edit()
    {
        $module = 'courses';
        $mode = 'edit';

        $record = $this->model->findById(
            validId($_GET['id'] ?? 0)
        );

        if (!$record) {
            flash(t('Không tìm thấy môn học', 'Course not found'));
            redirect('courses');
        }

        $lecturers = (new User())->lecturers();

        require __DIR__ . '/../Views/management/page.php';
    }

    public function store()
    {
        $this->save();
    }

    public function update()
    {
        checkPost();

        $id = validId($_POST['id'] ?? 0);

        if (!$id) {
            http_response_code(400);
            return;
        }

        $this->save($id);
    }

    private function save($id = 0)
    {
        checkPost();

        if ($id && !$this->model->findById($id)) {
            flash(t('Không tìm thấy môn học', 'Course not found'));
            redirect('courses');
        }

        $code = input('course_code');
        $name = input('course_name');
        $description = input('description');

        $lecturer = validId($_POST['lecturer_id'] ?? 0);
        $teacher = (new User())->findById($lecturer);

        $existing = $this->model->findByCode($code);

        if ($code === '' ||
            mb_strlen($code) > 30 ||
            $name === '' ||
            mb_strlen($name) > 150 ||
            strlen($description) > 65535 ||
            !$teacher ||
            $teacher['role'] !== 'lecturer') {

            $error = t(
                'Kiểm tra thông tin môn học và giảng viên',
                'Check course details and lecturer'
            );

        } elseif ($existing && (int)$existing['id'] !== $id) {

            $error = t(
                'Mã môn học đã tồn tại',
                'Course code already exists'
            );
        }

        if (empty($error)) {
            try {
                $ok = $id
                    ? $this->model->update(
                        $id, $code, $name, $lecturer, $description
                    )
                    : $this->model->create(
                        $code, $name, $lecturer, $description
                    );

                if ($ok) {
                    flash(t('Đã lưu môn học', 'Course saved'));
                    redirect('courses');
                }

                $error = t('Lưu thất bại', 'Save failed');

            } catch (PDOException $ex) {
                $error = t(
                    'Không thể lưu môn học',
                    'Unable to save course'
                );
            }
        }

        $module = 'courses';
        $mode = $id ? 'edit' : 'create';

        $record = [
            'id' => $id,
            'course_code' => $code,
            'course_name' => $name,
            'lecturer_id' => $lecturer,
            'description' => $description
        ];

        $lecturers = (new User())->lecturers();

        require __DIR__ . '/../Views/management/page.php';
    }

    public function delete()
    {
        checkPost();

        try {
            $ok = $this->model->delete(
                validId($_POST['id'] ?? 0)
            );

            flash($ok
                ? t('Đã xóa môn học', 'Course deleted')
                : t('Không tìm thấy môn học', 'Course not found'));

        } catch (PDOException $ex) {
            flash(t(
                'Môn học còn dữ liệu liên quan',
                'Course has related records'
            ));
        }

        redirect('courses');
    }
}