
<?php

function e($value): string
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$checkedIn = !empty($record['checked_in_at'])
    ? date('Y-m-d\TH:i', strtotime($record['checked_in_at']))
    : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Attendance</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #1e3a8a;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 16px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #64748b;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Attendance Record</h1>

    <p>Record ID: <?= (int)$record['id'] ?></p>

    <form
        action="?route=attendance-update&id=<?= (int)$record['id'] ?>"
        method="POST"
    >
    <input
    type="hidden"
    name="_csrf_token"
    value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>"
>

        <input
            type="hidden"
            name="student_id"
            value="<?= e($record['student_id']) ?>"
        >

        <input
            type="hidden"
            name="class_session_id"
            value="<?= e($record['class_session_id']) ?>"
        >

        <label for="attendance_method_id">
            Attendance Method ID
        </label>

        <input
            type="number"
            id="attendance_method_id"
            name="attendance_method_id"
            min="1"
            value="<?= e($record['attendance_method_id']) ?>"
        >

        <label for="status">Attendance Status</label>

        <select id="status" name="status" required>

            <option
                value="present"
                <?= $record['status'] === 'present' ? 'selected' : '' ?>
            >
                Present
            </option>

            <option
                value="late"
                <?= $record['status'] === 'late' ? 'selected' : '' ?>
            >
                Late
            </option>

            <option
                value="absent"
                <?= $record['status'] === 'absent' ? 'selected' : '' ?>
            >
                Absent
            </option>

        </select>

        <label for="checked_in_at">Checked In At</label>

        <input
            type="datetime-local"
            id="checked_in_at"
            name="checked_in_at"
            value="<?= e($checkedIn) ?>"
        >

        <button type="submit">
            Update Attendance
        </button>

        <a href="?route=attendance" class="back">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
