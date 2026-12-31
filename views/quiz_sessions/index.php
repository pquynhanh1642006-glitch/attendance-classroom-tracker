<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Quản lý Quiz Sessions</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 960px; margin: 24px auto; padding: 0 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    input, select, textarea { width: 100%; padding: 6px; margin-bottom: 10px; box-sizing: border-box; }
    .error { color: #b00020; margin-bottom: 10px; }
    .btn { padding: 6px 12px; cursor: pointer; }
  </style>
</head>
<body>
  <h1>Quản lý bài kiểm tra ngắn (Quiz Sessions)</h1>

  <?php if (!empty($errors)): ?>
    <div class="error">
      <?php foreach ($errors as $e): ?>
        <div>• <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <h3><?= $editItem ? 'Sửa bài kiểm tra' : 'Thêm bài kiểm tra mới' ?></h3>
  <form method="post" action="index.php?action=<?= $editItem ? 'update' : 'create' ?>">
    <?php if ($editItem): ?>
      <input type="hidden" name="id" value="<?= (int)$editItem['id'] ?>">
    <?php endif; ?>

    <label>Buổi học</label>
    <select name="class_session_id" required>
      <?php foreach ($sessions as $s): ?>
        <option value="<?= (int)$s['id'] ?>" <?= ($editItem && $editItem['class_session_id'] == $s['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($s['title']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Tiêu đề</label>
    <input type="text" name="title" required value="<?= htmlspecialchars($editItem['title'] ?? '') ?>">

    <label>Mô tả</label>
    <textarea name="description" rows="2"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>

    <label>Điểm tối đa</label>
    <input type="number" step="0.5" name="max_score" required value="<?= htmlspecialchars($editItem['max_score'] ?? '10') ?>">

    <label>Bắt đầu</label>
    <input type="datetime-local" name="start_time" required
           value="<?= $editItem ? date('Y-m-d\TH:i', strtotime($editItem['start_time'])) : '' ?>">

    <label>Kết thúc</label>
    <input type="datetime-local" name="end_time" required
           value="<?= $editItem ? date('Y-m-d\TH:i', strtotime($editItem['end_time'])) : '' ?>">

    <button class="btn" type="submit"><?= $editItem ? 'Cập nhật' : 'Thêm bài kiểm tra' ?></button>
    <?php if ($editItem): ?>
      <a href="index.php">Hủy</a>
    <?php endif; ?>
  </form>

  <h3>Danh sách bài kiểm tra</h3>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Buổi học</th><th>Tiêu đề</th><th>Điểm</th><th>Bắt đầu</th><th>Kết thúc</th><th>Thao tác</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($quizzes as $q): ?>
        <tr>
          <td><?= (int)$q['id'] ?></td>
          <td><?= htmlspecialchars($q['session_title']) ?></td>
          <td><?= htmlspecialchars($q['title']) ?></td>
          <td><?= htmlspecialchars($q['max_score']) ?></td>
          <td><?= htmlspecialchars($q['start_time']) ?></td>
          <td><?= htmlspecialchars($q['end_time']) ?></td>
          <td>
            <a href="index.php?action=edit&id=<?= (int)$q['id'] ?>">Sửa</a> |
            <a href="index.php?action=delete&id=<?= (int)$q['id'] ?>" onclick="return confirm('Xóa bài kiểm tra này?')">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
