
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Attendance</title>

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

    <h1>Add Attendance Record</h1>

    <form action="?route=attendance-store" method="POST">
        <input
        type="hidden"
        name="_csrf_token"
        value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>"
    >

        <label for="student_id">Student ID</label>
        <input
            type="number"
            id="student_id"
            name="student_id"
            min="1"
            required
        >

        <label for="class_session_id">Class Session ID</label>
        <input
            type="number"
            id="class_session_id"
            name="class_session_id"
            min="1"
            required
        >

        <label for="attendance_method_id">
            Attendance Method ID
        </label>
        <input
            type="number"
            id="attendance_method_id"
            name="attendance_method_id"
            min="1"
            placeholder="Leave empty for manual or absent"
        >

        <label for="status">Attendance Status</label>
        <select id="status" name="status" required>
            <option value="">-- Select status --</option>
            <option value="present">Present</option>
            <option value="late">Late</option>
            <option value="absent">Absent</option>
        </select>

        <label for="checked_in_at">Checked In At</label>
        <input
            type="datetime-local"
            id="checked_in_at"
            name="checked_in_at"
        >

        <button type="submit">Save Attendance</button>

        <a href="?route=attendance" class="back">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
