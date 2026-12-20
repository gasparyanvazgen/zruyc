<?php declare(strict_types=1);

// user-related functions

function findUserByUsername(PDO $pdo, string $username): ?array {
    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    return $user === false ? null : $user;
}

function existsUserByUsername(PDO $pdo, string $username): bool {
    $stmt = $pdo->prepare('SELECT 1 FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);

    return $stmt->fetchColumn() !== false;
}

function saveUser(PDO $pdo, string $username, string $plainPassword): int {
    // the password is never stored as plain text
    $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
    $stmt->execute([$username, $hash]);

    return (int) $pdo->lastInsertId();
}

// news-related functions

function findAllNewsWithAuthorOrderByCreatedAtDesc(PDO $pdo): array {
    $stmt = $pdo->query('
        SELECT news.id, news.title, news.body, news.created_at, users.username
        FROM news
        JOIN users ON users.id = news.user_id
        ORDER BY news.created_at DESC, news.id DESC
    ');

    return $stmt->fetchAll();
}

function findNewsWithAuthorById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('
        SELECT news.title, news.body, news.created_at, users.username
        FROM news
        JOIN users ON users.id = news.user_id
        WHERE news.id = ?
        LIMIT 1
    ');
    $stmt->execute([$id]);
    $news = $stmt->fetch();

    return $news === false ? null : $news;
}

function saveNews(PDO $pdo, int $userId, string $title, string $body): int {
    $stmt = $pdo->prepare('INSERT INTO news (user_id, title, body) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $title, $body]);

    return (int) $pdo->lastInsertId();
}

// database table creation functions

function createUsersTableIfNotExists(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            username   TEXT NOT NULL UNIQUE,
            password   TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");
}

function createNewsTableIfNotExists(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS news (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id    INTEGER NOT NULL,
            title      TEXT NOT NULL,
            body       TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
}