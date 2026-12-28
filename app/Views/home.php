<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
        }

        header {
            background: #1e3a8a;
            color: white;
            padding: 25px;
        }

        main {
            padding: 30px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        h3 {
            color: #1e3a8a;
        }
    </style>
</head>
<body>

<header>
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>INS3064 - Final Project</p>
</header>

<main>
    <h2>Dashboard</h2>

    <div class="container">
        <div class="card">
            <h3>Users</h3>
            <p>User Management</p>
        </div>

        <div class="card">
            <h3>Courses</h3>
            <p>Course Management</p>
        </div>

        <div class="card">
            <h3>Class Sessions</h3>
            <p>Session Management</p>
        </div>

        <div class="card">
            <h3>Attendance</h3>
            <p>Flexible Attendance</p>
        </div>

        <div class="card">
            <h3>Quizzes</h3>
            <p>Quiz Management</p>
        </div>

        <div class="card">
            <h3>Interactions</h3>
            <p>Interaction Tracking</p>
        </div>

        <div class="card">
            <h3>Engagement Score</h3>
            <p>Student Engagement</p>
        </div>

        <div class="card">
            <h3>Alerts</h3>
            <p>Alert Engine</p>
        </div>
    </div>
</main>

</body>
</html>