<?php
require_once __DIR__ . '/../core/Database.php';

class Plan
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    // Create a new plan
    public function create($data)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO plans (name, description, price, duration, status, expiry_date) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssdsss",
            $data['name'],
            $data['description'],
            $data['price'],
            $data['duration'],
            $data['status'],
            $data['expiry_date']
        );
        return $stmt->execute();
    }

    // Update a plan
    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("
            UPDATE plans 
            SET name=?, description=?, price=?, duration=?, status=?, expiry_date=? 
            WHERE id=?
        ");
        $stmt->bind_param(
            "ssdsssi",
            $data['name'],
            $data['description'],
            $data['price'],
            $data['duration'],
            $data['status'],
            $data['expiry_date'],
            $id
        );
        return $stmt->execute();
    }

    // Delete a plan
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM plans WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

  public function getAllActivePlans()
    {
        $today = date("Y-m-d");
        $stmt = $this->conn->prepare("SELECT * FROM plans ORDER BY price ASC");
        $stmt->execute();
        $result = $stmt->get_result();
        $plans = [];

        while ($row = $result->fetch_assoc()) {
            // Automatically set status based on expiry_date
            if ($row['expiry_date'] && $row['expiry_date'] < $today) {
                $row['status'] = 'Inactive';
            }
            $plans[] = $row;
        }

        return $plans;
    }

    // Get all plans (for admin dashboard)
    public function getAll()
    {
        $stmt = $this->conn->prepare("SELECT * FROM plans ORDER BY id DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        $plans = [];
        while ($row = $result->fetch_assoc()) {
            $plans[] = $row;
        }
        return $plans;
    }

    // Get plan by ID
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM plans WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>