<?php

require_once __DIR__ . '/../Management/bootstrap.php';
require_once __DIR__ . '/../Models/User.php';

class UserController
{
    private $model;

    public function __construct()
    {
        requireAdmin();
        $this->model = new User();
    }

    public function index()
    {
        $module = 'users';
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
        $module = 'users';
        $mode = 'create';
        $record = [];

        require __DIR__ . '/../Views/management/page.php';
    }

    public function edit()
    {
        $module = 'users';
        $mode = 'edit';

        $record = $this->model->findById(
            validId($_GET['id'] ?? 0)
        );

        if (!$record) {
            flash(t('Không tìm thấy tài khoản', 'User not found'));
            redirect('users');
        }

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

        $name = input('full_name');
        $email = input('email');
        $role = input('role');
        $password = $_POST['password'] ?? '';

        $old = $id ? $this->model->findById($id) : false;

        if ($id && !$old) {
            flash(t('Không tìm thấy tài khoản', 'User not found'));
            redirect('users');
        }

        $existing = $this->model->findByEmail($email);

        if ($name === '' ||
            mb_strlen($name) > 100 ||
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !in_array($role, ['admin', 'lecturer', 'student'], true) ||
            (!$id && (!is_string($password) ||
                strlen($password) < 8 ||
                strlen($password) > 72))) {

            $error = t(
                'Dữ liệu không hợp lệ. Kiểm tra các trường nhập.',
                'Invalid data. Check the form fields.'
            );

        } elseif ($existing && (int)$existing['id'] !== $id) {

            $error = t('Email đã tồn tại', 'Email already exists');

        } elseif ($old && $old['role'] === 'admin'
            && $role !== 'admin') {

            $error = t(
                'Không thể hạ quyền quản trị viên',
                'Cannot downgrade administrator'
            );

        } elseif ($old && $role !== 'lecturer'
            && $this->model->hasCourses($id)) {

            $error = t(
                'Hãy chuyển môn học sang giảng viên khác trước',
                'Reassign courses to another lecturer first'
            );
        }

        if (empty($error)) {
            try {
                $ok = $id
                    ? $this->model->update($id, $name, $email, $role)
                    : $this->model->create($name, $email, $password, $role);

                if ($ok) {
                    flash(t('Đã lưu tài khoản', 'User saved'));
                    redirect('users');
                }

                $error = t('Lưu thất bại', 'Save failed');

            } catch (PDOException $ex) {
                $error = t(
                    'Không thể lưu dữ liệu',
                    'Unable to save data'
                );
            }
        }

        $module = 'users';
        $mode = $id ? 'edit' : 'create';

        $record = [
            'id' => $id,
            'full_name' => $name,
            'email' => $email,
            'role' => $role
        ];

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
                ? t('Xóa thành công', 'User deleted')
                : t('Không thể xóa tài khoản', 'Cannot delete user'));

        } catch (PDOException $ex) {
            flash(t(
                'Tài khoản còn dữ liệu liên quan',
                'User has related records'
            ));
        }

        redirect('users');
    }
}