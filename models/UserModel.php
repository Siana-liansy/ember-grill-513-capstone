<?php
// models/UserModel.php  -  customer registration and login (users table).
class UserModel
{
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function attempt(string $email, string $password): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            return $row;
        }
        return null;
    }

    public function register(string $name, string $email, string $phone, string $password): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email, phone, password_hash) VALUES (?,?,?,?)');
        return $stmt->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function exists(string $email): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
