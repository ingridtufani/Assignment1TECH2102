<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ffd6e8, #fff0f7);
            color: #5c3a4a;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: #fff8fc;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(180, 120, 150, 0.2);
        }

        h1, h2 {
            color: #d86c9a;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .welcome {
            font-size: 16px;
            font-weight: bold;
        }

        .logout {
            text-decoration: none;
            background-color: #f48fb1;
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: bold;
        }

        .logout:hover {
            background-color: #ec729c;
        }

        .message {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .success {
            background-color: #e7f8ec;
            color: #2f7a4d;
        }

        .error {
            background-color: #ffe0e6;
            color: #a94461;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid #f5c2d5;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #f2b6cf;
            border-radius: 10px;
            box-sizing: border-box;
        }

        button {
            background-color: #f48fb1;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #ec729c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background-color: #f8bbd0;
            color: #5c3a4a;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #f6d6e3;
        }

        tr:hover {
            background-color: #fff3f8;
        }

        .delete-link {
            color: #d63384;
            font-weight: bold;
            text-decoration: none;
        }

        .delete-link:hover {
            text-decoration: underline;
        }

        label {
            font-weight: bold;
        }

        .empty-text {
            background-color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #f5c2d5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div class="welcome">Welcome, <?php echo $_SESSION['username']; ?>!</div>
            <a class="logout" href="index.php?url=logout">Logout</a>
        </div>

        <h1>Student Management System</h1>
        <p>Manage student records in a simple and organized way.</p>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h2>Add Student</h2>

        <form method="POST" action="index.php?url=students/create">
            <label>Student Name</label>
            <input type="text" name="student_name" required>

            <label>Student ID</label>
            <input type="text" name="student_id" required>

            <label>Email Address</label>
            <input type="email" name="email_address" required>

            <button type="submit">Add Student</button>
        </form>

        <h2>Student List</h2>

        <?php if (!empty($students)): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Student ID</th>
                    <th>Email Address</th>
                    <th>Action</th>
                </tr>

                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo $student['id']; ?></td>
                        <td><?php echo $student['student_name']; ?></td>
                        <td><?php echo $student['student_id']; ?></td>
                        <td><?php echo $student['email_address']; ?></td>
                        <td>
                            <a class="delete-link" href="index.php?url=students/delete&id=<?php echo $student['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <div class="empty-text">No students found.</div>
        <?php endif; ?>
    </div>
</body>
</html>