<?php
declare(strict_types=1);

require_once __DIR__ . '/queries.php';

// create a new SQLite database connection
$dbPath = __DIR__ . '/../data/blog.sqlite';

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON');

// create tables if they don't exist
createUsersTableIfNotExists($pdo);
createNewsTableIfNotExists($pdo);