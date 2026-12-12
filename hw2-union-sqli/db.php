<?php
/**
 * db.php — Homework 2: Union Select Shop (Web, 250 pts)
 * Seeds a SQLite database with a "products" table (3 columns) and a
 * hidden "admin_notes" table (also 3-wide once selected) holding the flag.
 */
$dbFile = __DIR__ . '/shop.db';
$needsSeed = !file_exists($dbFile);

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT); // silent on purpose: raw errors help enumeration

if ($needsSeed) {
    $pdo->exec("CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT, price TEXT)");
    $pdo->exec("INSERT INTO products (name, price) VALUES
        ('Laptop Stand', '12 JOD'),
        ('Wireless Mouse', '8 JOD'),
        ('Mechanical Keyboard', '25 JOD'),
        ('USB-C Hub', '15 JOD')
    ");

    $pdo->exec("CREATE TABLE admin_notes (id INTEGER PRIMARY KEY, note TEXT)");
    $pdo->exec("INSERT INTO admin_notes (note) VALUES ('ahu{uni0n_s3lect_for_the_win}')");
}

return $pdo;
