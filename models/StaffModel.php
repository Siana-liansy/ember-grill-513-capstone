<?php
// models/StaffModel.php  -  hashed password check with password_verify().
class StaffModel
{
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function attempt(string $username, string $password): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM staff WHERE username = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            return $row;
        }
        return null;
    }
}
