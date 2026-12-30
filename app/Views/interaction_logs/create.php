<?php

$csrfToken = is_string($csrf_token ?? null)
    ? $csrf_token
    : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Interaction Log</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #263238;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            margin-top: 22px;
            background: #1976d2;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-button {
            background: #757575;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Add New Interaction</h1>

    <p>Enter the information of the student's interaction.</p>

    <form method="POST" action="?route=interaction-log-store">

        <input
            type="hidden"
            name="_csrf_token"
            value="<?= htmlspecialchars(
                $csrfToken,
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

        <label for="student_id">
            Student ID
        </label>

        <input
            type="number"
            id="student_id"
            name="student_id"
            min="1"
            step="1"
            required
        >

        <label for="class_session_id">
            Class Session ID
        </label>

        <input
            type="number"
            id="class_session_id"
            name="class_session_id"
            min="1"
            step="1"
            required
        >

        <label for="interaction_type">
            Interaction Type
        </label>

        <select
            id="interaction_type"
            name="interaction_type"
            required
        >
            <option value="">-- Select interaction type --</option>
            <option value="question">Question</option>
            <option value="answer">Answer</option>
            <option value="discussion">Discussion</option>
        </select>

        <label for="points">
            Points
        </label>

        <input
            type="number"
            id="points"
            name="points"
            min="0"
            step="1"
            value="0"
            required
        >

        <button type="submit" class="button">
            Save Interaction
        </button>

        <a
            href="?route=interaction-logs"
            class="button back-button"
        >
            Back
        </a>

    </form>

</div>

</body>
</html>