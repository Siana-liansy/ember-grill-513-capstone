<?php
// models/OrderModel.php  -  every SQL statement about orders lives here.
class OrderModel
{
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function create(array $head, array $lines): int
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('INSERT INTO orders (customer_name, customer_phone, order_type, address, status, total, created_at)
                                         VALUES (?,?,?,?,\'new\',0,datetime(\'now\'))');
            $stmt->execute([$head['name'], $head['phone'], $head['type'], $head['address']]);
            $id = (int)$this->pdo->lastInsertId();
            $ins = $this->pdo->prepare('INSERT INTO order_items (order_id, dish_id, dish_name, qty, unit_price) VALUES (?,?,?,?,?)');
            $total = 0.0;
            foreach ($lines as $l) {
                $ins->execute([$id, $l['id'], $l['name'], $l['qty'], $l['price']]);
                $total += $l['qty'] * (float)$l['price'];
            }
            $upd = $this->pdo->prepare('UPDATE orders SET total = ? WHERE id = ?');
            $upd->execute([round($total, 2), $id]);
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function items(int $orderId): array
    {
        $stmt = $this->pdo->prepare('SELECT dish_id, dish_name, qty, unit_price, qty * unit_price AS line_total
                                     FROM order_items WHERE order_id = ?');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders ORDER BY created_at DESC, id DESC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function byPhone(string $phone): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE customer_phone = ? ORDER BY created_at DESC, id DESC');
        $stmt->execute([$phone]);
        return $stmt->fetchAll();
    }

    public function kitchen(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE status IN ('new','preparing','ready')
                                     ORDER BY created_at ASC, id ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function dishesFor(int $orderId): array
    {
        $stmt = $this->pdo->prepare('SELECT dish_name, qty FROM order_items WHERE order_id = ?');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function setStatus(int $id, string $status): void
    {
        $stmt = $this->pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public function revenue(): float
    {
        $stmt = $this->pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE status = 'served'");
        $stmt->execute();
        return (float)$stmt->fetchColumn();
    }

    public function lastSevenDays(): array
    {
        $stmt = $this->pdo->prepare("SELECT date(created_at) AS day, ROUND(SUM(total),2) AS revenue
                                     FROM orders WHERE status = 'served' AND date(created_at) >= date('now','-6 days')
                                     GROUP BY date(created_at) ORDER BY day");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function topFive(): array
    {
        $stmt = $this->pdo->prepare("SELECT oi.dish_name, SUM(oi.qty) AS qty
                                     FROM order_items oi JOIN orders o ON o.id = oi.order_id
                                     WHERE o.status = 'served'
                                     GROUP BY oi.dish_name ORDER BY qty DESC LIMIT 5");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function recentTen(): array
    {
        $stmt = $this->pdo->prepare('SELECT id, customer_name, total, status FROM orders
                                     ORDER BY created_at DESC, id DESC LIMIT 10');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
