
<?php
require_once __DIR__ . "/Database.php";

class Authentication
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    public function isAdminIdExists($adminId)
    {
        $sql = "SELECT id FROM admins WHERE admin_id = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $adminId);
        $stmt->execute();

        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    public function isPhoneExists($phone)
    {
        $sql = "SELECT id FROM admins WHERE phone = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $phone);
        $stmt->execute();

        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    public function registerAdmin($name, $gender, $email, $phone, $adminId, $role, $password, $message)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO admins (name, gender, email, phone, admin_id, role, password_hash, message)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssssss",
            $name,
            $gender,
            $email,
            $phone,
            $adminId,
            $role,
            $passwordHash,
            $message
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function getAdminById($adminId)
    {
        $sql = "SELECT * FROM admins WHERE admin_id = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $adminId);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        $stmt->close();

        return $admin;
    }

    public function verifyAdminPassword($password, $passwordHash)
    {
        return password_verify($password, $passwordHash);
    }

    public function authenticateAdmin($adminId, $password)
    {
        $sql = "SELECT id, admin_id, role, password_hash
                FROM admins
                WHERE admin_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $adminId);

        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        $result = $stmt->get_result();
        $account = $result ? $result->fetch_assoc() : null;

        $stmt->close();

        if ($account && password_verify($password, $account["password_hash"])) {
            return $account;
        }

        return null;
    }
}
