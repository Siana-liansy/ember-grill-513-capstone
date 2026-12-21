# Ember Grill — Online Ordering Website

**Student:** Siana (Liao Xiangyi / 廖湘怡) · **Student ID:** 243190717 · **Course:** ICTWEB513

Ember Grill, 88 Pitt Street, Sydney NSW 2000 — an online ordering and operations system for a restaurant. Customers browse the menu and place an order; staff manage stock, the kitchen queue, orders and the revenue dashboard.

## Live links

- Website: https://learn599.asuscomm.com:4040/~s243190717/513/513_capstone/index.php?r=home
- JSON menu endpoint: https://learn599.asuscomm.com:4040/~s243190717/513/513_capstone/api/menu.php
- Figma design: https://www.figma.com/design/SmWakdFf5r2SqvrnvdW1D0/Ember-Grill-Capstone---Siana-243190717
- Figma prototype: https://www.figma.com/proto/SmWakdFf5r2SqvrnvdW1D0/Ember-Grill-Capstone---Siana-243190717?node-id=2-7525

## Technology

- PHP 8.x with PDO, SQLite database stored outside `public_html`
- Apache web server on the student shared host, HTTPS/TLS
- HTML, CSS (`assets/style.css`) and vanilla JavaScript
- MVC-style folder layout: controllers, models, views

## Features

- Two menu sources: a PHP array and a SQLite-backed menu
- Menu search, session cart, checkout that saves the order and line items
- Order lookup and reorder
- Support form with server-side validation and SMTP mail to the customer and the restaurant admin; the ticket is saved to the database
- Staff session gate, stock control, FIFO kitchen queue, order lifecycle (new → preparing → ready → served, plus cancelled/refunded)
- Revenue dashboard and the JSON endpoint

## Folder structure

| Folder / file | Purpose |
| --- | --- |
| `index.php` | Single entry point, route table, autoloader and PDO bootstrap |
| `config/db.php` | PDO handle, schema and seed data |
| `controllers/` | Home, Menu, Cart, Checkout, Lookup, Customer, Staff, Support controllers |
| `models/` | Dish, MenuArray, Order, User, Staff, Support models |
| `views/` | Header, footer and all public/staff page templates |
| `api/menu.php` | JSON menu endpoint |
| `send_email/` | Support form, validation, ticket save and SMTP mailer |
| `includes/helpers.php` | Shared helper functions |
| `assets/style.css` | Site stylesheet |
| `img/` | Dish images |
| `schema.sql` | CREATE TABLE and INSERT statements |
