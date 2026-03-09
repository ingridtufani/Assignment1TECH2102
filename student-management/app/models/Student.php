<?php

class Student
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll()
    {
        $query = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $this->db->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($student_name, $student_id, $email_address)
    {
        $query = "INSERT INTO students (student_name, student_id, email_address)
                  VALUES (:student_name, :student_id, :email_address)";
        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':student_name' => $student_name,
            ':student_id' => $student_id,
            ':email_address' => $email_address
        ]);
    }

    public function delete($id)
    {
        $query = "DELETE FROM students WHERE id = :id";
        $stmt = $this->db->prepare($query);

        return $stmt->execute([':id' => $id]);
    }

    public function findByStudentId($student_id)
    {
        $query = "SELECT * FROM students WHERE student_id = :student_id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':student_id' => $student_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}