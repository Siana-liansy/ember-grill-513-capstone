<?php
// config/db.php  -  one PDO handle + first-run schema and seed data.
// The SQLite file lives OUTSIDE public_html (three folders up from /513/config),
// so nobody can download the database with a browser.
$dbDir  = __DIR__ . '/../../../../db';
$dbFile = $dbDir . '/restaurant_513.db';
if (!is_dir($dbDir)) { mkdir($dbDir, 0775, true); }

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA busy_timeout = 5000');

$schema = [
"CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    sort_order INTEGER NOT NULL DEFAULT 0
)",
"CREATE TABLE IF NOT EXISTS dishes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    category TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL,
    image TEXT,
    rating REAL NOT NULL DEFAULT 4.5,
    quantity_remaining INTEGER NOT NULL DEFAULT 20
)",
"CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phone TEXT NOT NULL,
    password_hash TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
)",
"CREATE TABLE IF NOT EXISTS staff (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'staff'
)",
"CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_name TEXT,
    customer_phone TEXT,
    order_type TEXT NOT NULL DEFAULT 'pickup',
    address TEXT,
    status TEXT NOT NULL DEFAULT 'new',
    total REAL NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
)",
"CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    dish_id INTEGER NOT NULL,
    dish_name TEXT,
    qty INTEGER NOT NULL,
    unit_price REAL NOT NULL
)",
"CREATE TABLE IF NOT EXISTS support_tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
)",
"CREATE INDEX IF NOT EXISTS idx_items_order ON order_items(order_id)"
];
foreach ($schema as $sql) { $pdo->exec($sql); }

// ------------------------------------------------------------------ seed
if ((int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn() === 0) {
    $ins = $pdo->prepare('INSERT INTO categories (name, sort_order) VALUES (?, ?)');
    foreach ([['Starters',1],['Pizza',2],['Salads',3],['Pasta',4],['Grill',5]] as $c) {
        $ins->execute($c);
    }
}

if ((int)$pdo->query('SELECT COUNT(*) FROM dishes')->fetchColumn() === 0) {
    // 15 items, 5 categories, images dish1..dish8 reused, one dish at stock 0.
    $menu = [
        ['Garlic Prawn Skewers','Starters',6.50,'Tiger prawns, garlic butter, lemon','img/dish1.jpg',4.6,20],
        ['Salt and Pepper Squid','Starters',8.90,'Crisp squid, chilli, spring onion','img/dish2.jpg',4.4,14],
        ['Bruschetta Trio','Starters',7.50,'Tomato, mushroom and olive on sourdough','img/dish3.jpg',4.3,12],
        ['Margherita Pizza','Pizza',12.99,'Tomato, mozzarella, fresh basil','img/dish4.jpg',4.8,20],
        ['Pepperoni Pizza','Pizza',14.99,'Double pepperoni, chilli flakes','img/dish5.jpg',4.7,20],
        ['Roast Pumpkin Pizza','Pizza',15.50,'Pumpkin, feta, sage, honey','img/dish6.jpg',4.5,0],
        ['Caesar Salad','Salads',8.99,'Cos lettuce, parmesan, croutons','img/dish3.jpg',4.6,20],
        ['Greek Salad','Salads',9.99,'Feta, olives, cucumber, oregano','img/dish2.jpg',4.4,10],
        ['Spaghetti Bolognese','Pasta',13.99,'Slow cooked beef ragu, parmesan','img/dish7.jpg',4.8,20],
        ['Penne Arrabbiata','Pasta',11.99,'Tomato, garlic, dried chilli','img/dish1.jpg',4.5,16],
        ['Pumpkin and Sage Risotto','Pasta',16.50,'Arborio rice, pumpkin, parmesan','img/dish6.jpg',4.4,12],
        ['Grilled Barramundi','Grill',24.50,'Lemon butter, seasonal greens','img/dish7.jpg',4.9,15],
        ['Chargrilled Chicken','Grill',19.90,'Half chicken, smoked paprika','img/dish8.jpg',4.7,18],
        ['Lamb Backstrap','Grill',26.90,'Rosemary, red wine jus','img/dish5.jpg',4.8,9],
        ['Ember Steak 300g','Grill',32.00,'Wagyu, burnt butter, watercress','img/dish8.jpg',4.9,7],
    ];
    $ins = $pdo->prepare('INSERT INTO dishes (name, category, description, price, image, rating, quantity_remaining)
                          VALUES (?,?,?,?,?,?,?)');
    foreach ($menu as $m) { $ins->execute($m); }
}

if ((int)$pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn() === 0) {
    $ins = $pdo->prepare('INSERT INTO staff (username, password_hash, role) VALUES (?,?,?)');
    $ins->execute(['siana', password_hash('Grill513!', PASSWORD_DEFAULT), 'manager']);
}

if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
    $ins = $pdo->prepare('INSERT INTO users (name, email, phone, password_hash) VALUES (?,?,?,?)');
    $ins->execute(['Siana Liao', 'siana@example.com', '0412 345 678', password_hash('Ember2026!', PASSWORD_DEFAULT)]);
}

if ((int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn() === 0) {
    $seed = [
        ['Priya Nair','0411 222 333','pickup','', 'served',   7200, [[4,2],[13,1]]],
        ['Guest','0400 111 222','delivery','18 Kent St, Sydney','served', 2880, [[5,1],[7,1]]],
        ['Amelia Chen','0422 333 444','pickup','', 'served',    240, [[12,1],[8,1],[10,1]]],
        ['Daniel Wu','0455 666 777','delivery','22 Sussex St, Sydney','ready', 6, [[13,1],[7,1]]],
        ['Guest','0400 000 000','pickup','', 'preparing', 12, [[5,2]]],
        ['Harper Lee','0488 999 000','pickup','', 'new', 15, [[9,1],[8,1]]],
        ['Guest','0412 000 111','delivery','5 York St, Sydney','new', 18, [[4,1],[12,1]]],
        ['Nathan Cole','0433 777 888','pickup','', 'cancelled', 90, [[5,1]]],
    ];
    $dishStmt = $pdo->prepare('SELECT name, price FROM dishes WHERE id = ?');
    $orderIns = $pdo->prepare("INSERT INTO orders (customer_name, customer_phone, order_type, address, status, total, created_at)
                               VALUES (?,?,?,?,?,0,datetime('now', ?))");
    $itemIns  = $pdo->prepare('INSERT INTO order_items (order_id, dish_id, dish_name, qty, unit_price) VALUES (?,?,?,?,?)');
    $totalUpd = $pdo->prepare('UPDATE orders SET total = ? WHERE id = ?');
    foreach ($seed as $row) {
        [$cust,$phone,$type,$addr,$status,$mins,$lines] = $row;
        $orderIns->execute([$cust,$phone,$type,$addr,$status,'-' . $mins . ' minutes']);
        $id = (int)$pdo->lastInsertId();
        $total = 0.0;
        foreach ($lines as [$dishId,$qty]) {
            $dishStmt->execute([$dishId]);
            $d = $dishStmt->fetch();
            if (!$d) { continue; }
            $itemIns->execute([$id,$dishId,$d['name'],$qty,$d['price']]);
            $total += $qty * (float)$d['price'];
        }
        $totalUpd->execute([round($total,2),$id]);
    }
}

if ((int)$pdo->query('SELECT COUNT(*) FROM support_tickets')->fetchColumn() === 0) {
    $ins = $pdo->prepare('INSERT INTO support_tickets (name, email, subject, message) VALUES (?,?,?,?)');
    $ins->execute(['Priya Nair','priya@example.com','Allergy question','Could you confirm the pesto has no nuts?']);
}
