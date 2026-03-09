<?php

class StudentController
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }

        require_once '../app/models/Student.php';

        $studentModel = new Student();
        $students = $studentModel->getAll();

        $message = $_SESSION['message'] ?? '';
        $message_type = $_SESSION['message_type'] ?? '';

        unset($_SESSION['message']);
        unset($_SESSION['message_type']);

        require_once '../app/views/students/index.php';
    }

    public function create()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }

        require_once '../app/models/Student.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_name = trim($_POST['student_name']);
            $student_id = trim($_POST['student_id']);
            $email_address = trim($_POST['email_address']);

            if (empty($student_name) || empty($student_id) || empty($email_address)) {
                $_SESSION['message'] = "All student fields are required.";
                $_SESSION['message_type'] = "error";
            } else {
                $studentModel = new Student();
                $existingStudent = $studentModel->findByStudentId($student_id);

                if ($existingStudent) {
                    $_SESSION['message'] = "Student ID already exists.";
                    $_SESSION['message_type'] = "error";
                } else {
                    $studentModel->create($student_name, $student_id, $email_address);
                    $_SESSION['message'] = "Student added successfully.";
                    $_SESSION['message_type'] = "success";
                }
            }
        }

        header('Location: index.php?url=students');
        exit;
    }

    public function delete()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }

        require_once '../app/models/Student.php';

        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            $studentModel = new Student();
            $studentModel->delete($id);

            $_SESSION['message'] = "Student deleted successfully.";
            $_SESSION['message_type'] = "success";
        }

        header('Location: index.php?url=students');
        exit;
    }
}