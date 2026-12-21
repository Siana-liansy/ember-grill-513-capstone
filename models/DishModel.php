<?php
// models/DishModel.php  -  data source 2: SQLite through PDO prepared statements.
class DishModel
{
    private $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function all(): array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, category, description, price, image, rating, quantity_remaining
                                     FROM dishes ORDER BY category, name');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function categories(): array
    {
        $stmt = $this->pdo->prepare('SELECT name FROM categories ORDER BY sort_order');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM dishes WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function search(string $q): array
    {
        $like = '%' . $q . '%';
        $stmt = $this->pdo->prepare('SELECT id, name, category, description, price, image, rating, quantity_remaining
                                     FROM dishes
                                     WHERE name LIKE ? OR description LIKE ? OR category LIKE ?
                                     ORDER BY category, name');
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }

    public function setStock(int $id, int $qty): void
    {
        $stmt = $this->pdo->prepare('UPDATE dishes SET quantity_remaining = ? WHERE id = ?');
        $stmt->execute([$qty, $id]);
    }

    public function takeStock(int $id, int $qty): bool
    {
        // server-side guard: the UPDATE only succeeds when stock is still enough
        $stmt = $this->pdo->prepare('UPDATE dishes SET quantity_remaining = quantity_remaining - ?
                                    WHERE id = ? AND quantity_remaining >= ?');
        $stmt->execute([$qty, $id, $qty]);
        return $stmt->rowCount() > 0;
    }

    public function giveStock(int $id, int $qty): void
    {
        $stmt = $this->pdo->prepare('UPDATE dishes SET quantity_remaining = quantity_remaining + ? WHERE id = ?');
        $stmt->execute([$qty, $id]);
    }
}
