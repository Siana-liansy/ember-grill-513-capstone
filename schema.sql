-- schema.sql  -  ICTWEB513 Capstone, Ember Grill
-- Run once with: sqlite3 restaurant_513.db < schema.sql
-- config/db.php runs the same CREATE ... IF NOT EXISTS statements on first load.

CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    sort_order INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS dishes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    category TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL,
    image TEXT,
    rating REAL NOT NULL DEFAULT 4.5,
    quantity_remaining INTEGER NOT NULL DEFAULT 20
);

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phone TEXT NOT NULL,
    password_hash TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS staff (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'staff'
);

CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_name TEXT,
    customer_phone TEXT,
    order_type TEXT NOT NULL DEFAULT 'pickup',
    address TEXT,
    status TEXT NOT NULL DEFAULT 'new',
    total REAL NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    dish_id INTEGER NOT NULL,
    dish_name TEXT,
    qty INTEGER NOT NULL,
    unit_price REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS support_tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

INSERT INTO categories (name, sort_order) VALUES
('Starters',1),('Pizza',2),('Salads',3),('Pasta',4),('Grill',5);

INSERT INTO dishes (name, category, description, price, image, rating, quantity_remaining) VALUES
('Garlic Prawn Skewers','Starters','Tiger prawns, garlic butter, lemon',6.50,'img/dish1.jpg',4.6,20),
('Salt and Pepper Squid','Starters','Crisp squid, chilli, spring onion',8.90,'img/dish2.jpg',4.4,14),
('Bruschetta Trio','Starters','Tomato, mushroom and olive on sourdough',7.50,'img/dish3.jpg',4.3,12),
('Margherita Pizza','Pizza','Tomato, mozzarella, fresh basil',12.99,'img/dish4.jpg',4.8,20),
('Pepperoni Pizza','Pizza','Double pepperoni, chilli flakes',14.99,'img/dish5.jpg',4.7,20),
('Roast Pumpkin Pizza','Pizza','Pumpkin, feta, sage, honey',15.50,'img/dish6.jpg',4.5,0),
('Caesar Salad','Salads','Cos lettuce, parmesan, croutons',8.99,'img/dish3.jpg',4.6,20),
('Greek Salad','Salads','Feta, olives, cucumber, oregano',9.99,'img/dish2.jpg',4.4,10),
('Spaghetti Bolognese','Pasta','Slow cooked beef ragu, parmesan',13.99,'img/dish7.jpg',4.8,20),
('Penne Arrabbiata','Pasta','Tomato, garlic, dried chilli',11.99,'img/dish1.jpg',4.5,16),
('Pumpkin and Sage Risotto','Pasta','Arborio rice, pumpkin, parmesan',16.50,'img/dish6.jpg',4.4,12),
('Grilled Barramundi','Grill','Lemon butter, seasonal greens',24.50,'img/dish7.jpg',4.9,15),
('Chargrilled Chicken','Grill','Half chicken, smoked paprika',19.90,'img/dish8.jpg',4.7,18),
('Lamb Backstrap','Grill','Rosemary, red wine jus',26.90,'img/dish5.jpg',4.8,9),
('Ember Steak 300g','Grill','WagyU, burnt butter, watercress',32.00,'img/dish8.jpg',4.9,7);
