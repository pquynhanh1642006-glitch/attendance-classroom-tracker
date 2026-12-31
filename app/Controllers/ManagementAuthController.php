<?php

require_once __DIR__ . '/../Management/bootstrap.php';
require_once __DIR__ . '/../Models/User.php';

class ManagementAuthController
{
    public function login()
    {
        $mode = 'login';
        $module = '';

        require __DIR__ . '/../Views/management/page.php';
    }

    public function authenticate()
    {
        checkPost();

        $email = input('email');
        $password = $_POST['password'] ?? '';

        $user = (new User())->findForLogin($email);

        if (!is_string($password) ||
            !$user ||
            $user['role'] !== 'admin' ||
            !password_verify($password, $user['password_hash'])) {

            flash(t(
                'Thông tin đăng nhập không chính xác',
                'Invalid login credentials'
            ));

            redirect('management/login');
        }

        session_regenerate_id(true);

        $_SESSION['management_admin_id'] = $user['id'];

        unset($_SESSION['management_csrf']);

        redirect('users');
    }

    public function logout()
    {
        checkPost();

        unset(
            $_SESSION['management_admin_id'],
            $_SESSION['management_csrf']
        );

        session_regenerate_id(true);

        redirect('management/login');
    }
}