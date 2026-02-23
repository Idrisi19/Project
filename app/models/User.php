<?php

require_once __DIR__ . '/../core/Database.php';

class User
{
    private $db;
    private $conn;


    public function __construct()
    {
        $this->db = Database::connect();
        $this->conn = Database::connect();
    }

    public function exists($email, $mobile)
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? OR mobile = ?");
        $stmt->bind_param("ss", $email, $mobile);
        $stmt->execute();
        $stmt->store_result();

        return $stmt->num_rows > 0;
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, mobile, password, otp) VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssss",
            $data['name'],
            $data['email'],
            $data['mobile'],
            $data['password'],
            $data['otp']
        );

        return $stmt->execute();
    }

    public function getByEmail($email)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function verifyUser($email)
    {
        $stmt = $this->conn->prepare("UPDATE users SET is_verified = 1, otp = NULL WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
    }
}
?>