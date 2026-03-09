<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Management System</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ffd6e8, #ffeaf4);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #5c3a4a;
        }

        .container {
            background-color: #fff8fc;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(180, 120, 150, 0.2);
            width: 360px;
            text-align: center;
        }

        h1 {
            margin-bottom: 10px;
            color: #d86c9a;
        }

        p.subtitle {
            margin-bottom: 25px;
            color: #8a6174;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #f2b6cf;
            border-radius: 10px;
            box-sizing: border-box;
            background-color: #fff;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #f48fb1;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #ec729c;
        }

        a {
            color: #d86c9a;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            background-color: #ffe0e6;
            color: #a94461;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        label {
            display: block;
            text-align: left;
            font-weight: bold;
            margin-bottom: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Create Account</h1>
        <p class="subtitle">Register a new user</p>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>
        </form>

        <p style="margin-top: 20px;">
            Already have an account?
            <a href="index.php">Go to Login</a>
        </p>
    </div>
</body>
</html>