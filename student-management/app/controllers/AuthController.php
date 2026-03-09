<?php

class AuthController
{
    public function login()
    {
        require_once '../app/models/User.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header('Location: index.php?url=students');
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        }

        require_once '../app/views/auth/login.php';
    }

    public function register()
    {
        require_once '../app/models/User.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            if (empty($username) || empty($email) || empty($password)) {
                $error = "All fields are required.";
            } else {
                $userModel = new User();
                $existingUser = $userModel->findByEmail($email);

                if ($existingUser) {
                    $error = "Email already registered.";
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    if ($userModel->create($username, $email, $hashedPassword)) {
                        header('Location: index.php');
                        exit;
                    } else {
                        $error = "Registration failed.";
                    }
                }
            }
        }

        require_once '../app/views/auth/register.php';
    }

    public function logout()
    {
        session_unset();
        session_destroy();

        header('Location: index.php');
        exit;
    }
}