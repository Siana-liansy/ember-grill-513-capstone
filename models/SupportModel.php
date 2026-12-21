<?php
// models/SupportModel.php  -  support form submissions saved as tickets.
class SupportModel
{
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function save(array $d): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO support_tickets (name, email, subject, message) VALUES (?,?,?,?)');
        $stmt->execute([$d['name'], $d['email'], $d['subject'], $d['message']]);
    }

    public function all(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM support_tickets ORDER BY created_at DESC, id DESC');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
