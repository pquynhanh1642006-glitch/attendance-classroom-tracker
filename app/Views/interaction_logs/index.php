<?php

// Chuẩn bị dữ liệu hiển thị
$logs = is_array($logs ?? null) ? $logs : [];
$totals = is_array($totals ?? null) ? $totals : [];

$csrfToken = is_string($csrf_token ?? null)
    ? $csrf_token
    : '';

$message = is_string($_GET['message'] ?? null)
    ? $_GET['message']
    : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Interaction Logs</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1, h2 {
            color: #263238;
        }

        .top-actions {
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            padding: 9px 15px;
            background: #1976d2;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .delete-button {
            background: #d32f2f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 30px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 11px;
            text-align: left;
        }

        th {
            background: #eaf1f8;
        }

        .message {
            padding: 12px;
            background: #e8f5e9;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .empty {
            color: #777;
            text-align: center;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Interaction Logs Management</h1>

    <p>Manage student classroom interactions and engagement points.</p>

    <?php if ($message !== ''): ?>
        <div class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="top-actions">

        <a href="?route=home" class="button">
            Home
        </a>

        <a href="?route=interaction-log-create" class="button">
            Add New Interaction
        </a>

    </div>

    <h2>Interaction History</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student ID</th>
                <th>Class Session ID</th>
                <th>Interaction Type</th>
                <th>Points</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($logs)): ?>

                <tr>
                    <td colspan="7" class="empty">
                        No interaction records found.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($logs as $log): ?>

                    <tr>
                        <td>
                            <?= (int) ($log['id'] ?? 0) ?>
                        </td>

                        <td>
                            <?= (int) ($log['student_id'] ?? 0) ?>
                        </td>

                        <td>
                            <?= (int) ($log['class_session_id'] ?? 0) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                (string) ($log['interaction_type'] ?? ''),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>
                            <?= (int) ($log['points'] ?? 0) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                (string) ($log['created_at'] ?? ''),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>

                            <a
                                href="?route=interaction-log-edit&id=<?= (int) $log['id'] ?>"
                                class="button"
                            >
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="?route=interaction-log-delete"
                                onsubmit="return confirm('Are you sure you want to delete this interaction?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $log['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="_csrf_token"
                                    value="<?= htmlspecialchars(
                                        $csrfToken,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                >

                                <button
                                    type="submit"
                                    class="button delete-button"
                                >
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>

    <h2>Student Engagement Summary</h2>

    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Total Points</th>
                <th>Total Interactions</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($totals)): ?>

                <tr>
                    <td colspan="3" class="empty">
                        No engagement data available.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($totals as $total): ?>

                    <tr>
                        <td>
                            <?= (int) ($total['student_id'] ?? 0) ?>
                        </td>

                        <td>
                            <?= (int) ($total['total_points'] ?? 0) ?>
                        </td>

                        <td>
                            <?= (int) ($total['total_interactions'] ?? 0) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>