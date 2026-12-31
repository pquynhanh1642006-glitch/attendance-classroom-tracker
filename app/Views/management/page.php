<?php

if (!function_exists('csrfToken')) {
    http_response_code(403);
    exit;
}

$isUsers = $module === 'users';
$record = $record ?? [];
$keyword = $keyword ?? '';

$title = $mode === 'login'
    ? t('Đăng nhập quản trị', 'Admin Login')
    : ($isUsers
        ? t('Quản lý người dùng', 'User Management')
        : t('Quản lý môn học', 'Course Management'));

$roles = [
    'student' => t('Sinh viên', 'Student'),
    'lecturer' => t('Giảng viên', 'Lecturer'),
    'admin' => t('Quản trị viên', 'Administrator')
];

$route = $mode === 'login'
    ? 'management/login'
    : $module;

if (in_array($mode, ['create', 'edit'], true)) {
    $route .= '/' . $mode;
}

$params = ['route' => $route];

if (!empty($record['id'])) {
    $params['id'] = $record['id'];
}

if ($keyword !== '') {
    $params['keyword'] = $keyword;
}
?>

<!DOCTYPE html>
<html lang="<?= e(lang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="css/management.css">
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        Attendance Tracker
    </div>

    <p class="brand-sub">Classroom Management</p>

    <nav>
        <a href="index.php?route=home">
            <?= t('Trang chủ', 'Dashboard') ?>
        </a>

        <a href="index.php?route=users"
           class="<?= $isUsers ? 'active' : '' ?>">
            <?= t('Người dùng', 'Users') ?>
        </a>

        <a href="index.php?route=courses"
           class="<?= $module === 'courses' ? 'active' : '' ?>">
            <?= t('Môn học', 'Courses') ?>
        </a>
    </nav>

    <?php if (!empty($_SESSION['management_admin_id'])): ?>
        <form method="POST"
              action="index.php?route=management/logout">

            <input type="hidden" name="csrf"
                   value="<?= e(csrfToken()) ?>">

            <button class="logout">
                <?= t('Đăng xuất', 'Sign out') ?>
            </button>
        </form>
    <?php endif; ?>

</aside>

<main class="main">

    <header class="header">

        <h1><?= e($title) ?></h1>

        <div class="languages">

            <a class="<?= lang() === 'vi' ? 'selected' : '' ?>"
               href="index.php?<?= e(http_build_query(
                   $params + ['lang' => 'vi']
               )) ?>">VI</a>

            <a class="<?= lang() === 'en' ? 'selected' : '' ?>"
               href="index.php?<?= e(http_build_query(
                   $params + ['lang' => 'en']
               )) ?>">EN</a>

        </div>

    </header>

    <?php if (!empty($_SESSION['management_message'])): ?>

        <div class="notice">
            <?= e($_SESSION['management_message']) ?>
        </div>

        <?php unset($_SESSION['management_message']); ?>

    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>


    <?php if ($mode === 'login'): ?>

        <section class="panel form-panel">

            <form method="POST"
                  action="index.php?route=management/authenticate">

                <input type="hidden" name="csrf"
                       value="<?= e(csrfToken()) ?>">

                <label>Email</label>
                <input type="email" name="email" required>

                <label><?= t('Mật khẩu', 'Password') ?></label>
                <input type="password" name="password" required>

                <button class="btn">
                    <?= t('Đăng nhập', 'Sign in') ?>
                </button>

            </form>

        </section>


    <?php elseif ($mode === 'list'): ?>

        <div class="stats">

            <div class="stat-card">
                <p><?= t('Số kết quả', 'Results') ?></p>
                <strong><?= count($rows) ?></strong>
            </div>

            <?php if ($isUsers): ?>

                <?php foreach ($roles as $key => $label): ?>

                    <div class="stat-card">
                        <p><?= e($label) ?></p>
                        <strong>
                            <?= count(array_filter(
                                $rows,
                                fn($row) => $row['role'] === $key
                            )) ?>
                        </strong>
                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <section class="panel">

            <div class="toolbar">

                <form method="GET" class="search">

                    <input type="hidden" name="route"
                           value="<?= e($module) ?>">

                    <input type="search" name="keyword"
                           placeholder="<?= t('Tìm kiếm...', 'Search...') ?>"
                           value="<?= e($keyword) ?>">

                    <button class="btn">
                        <?= t('Tìm kiếm', 'Search') ?>
                    </button>

                </form>

                <a class="btn"
                   href="index.php?route=<?= e($module) ?>/create">

                    + <?= t('Thêm mới', 'Add new') ?>

                </a>

            </div>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>

                            <?php if ($isUsers): ?>

                                <th><?= t('Họ tên', 'Full name') ?></th>
                                <th>Email</th>
                                <th><?= t('Vai trò', 'Role') ?></th>
                                <th><?= t('Ngày tạo', 'Created at') ?></th>

                            <?php else: ?>

                                <th><?= t('Mã môn', 'Course code') ?></th>
                                <th><?= t('Tên môn', 'Course name') ?></th>
                                <th><?= t('Giảng viên', 'Lecturer') ?></th>
                                <th><?= t('Mô tả', 'Description') ?></th>

                            <?php endif; ?>

                            <th><?= t('Thao tác', 'Actions') ?></th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($rows)): ?>

                        <tr>
                            <td colspan="6" class="empty">
                                <?= t('Không có dữ liệu', 'No records found') ?>
                            </td>
                        </tr>

                    <?php endif; ?>

                    <?php foreach ($rows as $row): ?>

                        <tr>
                            <td><?= (int)$row['id'] ?></td>

                            <?php if ($isUsers): ?>

                                <td><?= e($row['full_name']) ?></td>
                                <td><?= e($row['email']) ?></td>

                                <td>
                                    <span class="role">
                                        <?= e($roles[$row['role']] ?? '') ?>
                                    </span>
                                </td>

                                <td><?= e($row['created_at']) ?></td>

                            <?php else: ?>

                                <td><?= e($row['course_code']) ?></td>
                                <td><?= e($row['course_name']) ?></td>
                                <td><?= e($row['lecturer_name']) ?></td>
                                <td><?= e($row['description']) ?></td>

                            <?php endif; ?>

                            <td class="actions">

                                <a class="edit"
                                   href="index.php?route=<?= e($module) ?>/edit&id=<?= (int)$row['id'] ?>">

                                    <?= t('Sửa', 'Edit') ?>

                                </a>

                                <?php if (!$isUsers ||
                                    $row['role'] !== 'admin'): ?>

                                    <form method="POST"
                                          action="index.php?route=<?= e($module) ?>/delete"
                                          onsubmit="return confirm('<?= t(
                                              'Bạn có chắc muốn xóa?',
                                              'Are you sure you want to delete?'
                                          ) ?>')">

                                        <input type="hidden" name="csrf"
                                               value="<?= e(csrfToken()) ?>">

                                        <input type="hidden" name="id"
                                               value="<?= (int)$row['id'] ?>">

                                        <button class="delete">
                                            <?= t('Xóa', 'Delete') ?>
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>


    <?php else: ?>

        <section class="panel form-panel">

            <h2>
                <?= $mode === 'edit'
                    ? t('Chỉnh sửa thông tin', 'Edit information')
                    : t('Thêm mới', 'Add new') ?>
            </h2>

            <form method="POST"
                  action="index.php?route=<?= e($module) ?>/<?= $mode === 'edit' ? 'update' : 'store' ?>">

                <input type="hidden" name="csrf"
                       value="<?= e(csrfToken()) ?>">

                <input type="hidden" name="id"
                       value="<?= (int)($record['id'] ?? 0) ?>">

                <?php if ($isUsers): ?>

                    <label><?= t('Họ và tên', 'Full name') ?></label>
                    <input type="text" name="full_name"
                           maxlength="100"
                           value="<?= e($record['full_name'] ?? '') ?>"
                           required>

                    <label>Email</label>
                    <input type="email" name="email"
                           maxlength="150"
                           value="<?= e($record['email'] ?? '') ?>"
                           required>

                    <?php if ($mode === 'create'): ?>

                        <label><?= t('Mật khẩu', 'Password') ?></label>
                        <input type="password" name="password"
                               minlength="8" required>

                    <?php endif; ?>

                    <label><?= t('Vai trò', 'Role') ?></label>

                    <select name="role">

                        <?php foreach ($roles as $key => $label): ?>

                            <option value="<?= e($key) ?>"
                                <?= ($record['role'] ?? 'student') === $key
                                    ? 'selected' : '' ?>>

                                <?= e($label) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                <?php else: ?>

                    <label><?= t('Mã môn học', 'Course code') ?></label>
                    <input type="text" name="course_code"
                           maxlength="30"
                           value="<?= e($record['course_code'] ?? '') ?>"
                           required>

                    <label><?= t('Tên môn học', 'Course name') ?></label>
                    <input type="text" name="course_name"
                           maxlength="150"
                           value="<?= e($record['course_name'] ?? '') ?>"
                           required>

                    <label><?= t('Giảng viên', 'Lecturer') ?></label>

                    <select name="lecturer_id" required>

                        <option value="">
                            <?= t('Chọn giảng viên', 'Select lecturer') ?>
                        </option>

                        <?php foreach ($lecturers as $lecturer): ?>

                            <option value="<?= (int)$lecturer['id'] ?>"
                                <?= (int)($record['lecturer_id'] ?? 0)
                                    === (int)$lecturer['id']
                                    ? 'selected' : '' ?>>

                                <?= e($lecturer['full_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <label><?= t('Mô tả', 'Description') ?></label>

                    <textarea name="description"
                              rows="5"><?= e($record['description'] ?? '') ?></textarea>

                <?php endif; ?>

                <div class="form-buttons">

                    <button class="btn">
                        <?= t('Lưu thông tin', 'Save') ?>
                    </button>

                    <a class="cancel"
                       href="index.php?route=<?= e($module) ?>">

                        <?= t('Quay lại', 'Back') ?>

                    </a>

                </div>

            </form>

        </section>

    <?php endif; ?>

</main>

</body>
</html>