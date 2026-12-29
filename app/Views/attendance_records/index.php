
<?php
// Hàm bảo vệ nội dung hiển thị khỏi HTML không mong muốn
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Records</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
            color: #1f2937;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            color: #1e3a8a;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            background: #2563eb;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .status {
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 25px;
        }

        .action-link {
            color: #2563eb;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 15px;
                overflow-x: auto;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            table {
                min-width: 750px;
            }
        }

.delete-btn {
    padding: 7px 10px;
    border: none;
    border-radius: 5px;
    background: #dc2626;
    color: white;
    cursor: pointer;
}

.delete-btn:hover {
    background: #b91c1c;
}

    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Attendance Records</h1>

        <a href="?route=attendance-create" class="btn">
            + Add Attendance
        </a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="message">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student ID</th>
                <th>Class Session ID</th>
                <th>Method ID</th>
                <th>Status</th>
                <th>Checked In At</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php if (empty($records)): ?>

            <tr>
                <td colspan="7" class="empty">
                    No attendance records found.
                </td>
            </tr>

        <?php else: ?>

            <?php foreach ($records as $record): ?>

                <tr>
                    <td><?= e($record['id']) ?></td>

                    <td><?= e($record['student_id']) ?></td>

                    <td><?= e($record['class_session_id']) ?></td>

                    <td>
                        <?= e($record['attendance_method_id'] ?? 'Manual / N/A') ?>
                    </td>

                    <td class="status">
                        <?= e(ucfirst($record['status'])) ?>
                    </td>

                    <td>
                        <?= e($record['checked_in_at'] ?? 'N/A') ?>
                    </td>

                    
<td>
    <!-- Nút chỉnh sửa -->
    <a
        class="action-link"
        href="?route=attendance-edit&id=<?= e($record['id']) ?>"
    >
        Edit
    </a>

    <!-- Form xóa bản ghi -->
    <form
        action="?route=attendance-delete"
        method="POST"
        style="display: inline;"
        onsubmit="return confirm('Are you sure you want to delete this record?');"
    >
    <input
    type="hidden"
    name="_csrf_token"
    value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>"
>
        <input
            type="hidden"
            name="id"
            value="<?= e($record['id']) ?>"
        >

        <button type="submit" class="delete-btn">
            Delete
        </button>
    </form>
</td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>
    </table>

    <p>
        <a href="?route=home" class="action-link">
            ← Back to Dashboard
        </a>
    </p>

</div>

</body>
</html>
