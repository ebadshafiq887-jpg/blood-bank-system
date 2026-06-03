<?php
function initSchema(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS donors (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            first_name  TEXT NOT NULL,
            last_name   TEXT NOT NULL,
            email       TEXT UNIQUE NOT NULL,
            password    TEXT NOT NULL,
            address     TEXT,
            city        TEXT,
            blood_group TEXT NOT NULL CHECK(blood_group IN ('A+','A-','B+','B-','AB+','AB-','O+','O-')),
            contact     TEXT,
            gender      TEXT NOT NULL CHECK(gender IN ('Male','Female')),
            available   INTEGER NOT NULL DEFAULT 1,
            created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id        INTEGER PRIMARY KEY AUTOINCREMENT,
            email     TEXT UNIQUE NOT NULL,
            password  TEXT NOT NULL
        );
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS blood_requests (
            id                INTEGER PRIMARY KEY AUTOINCREMENT,
            requester_name    TEXT NOT NULL,
            requester_contact TEXT,
            requester_email   TEXT,
            blood_group       TEXT NOT NULL CHECK(blood_group IN ('A+','A-','B+','B-','AB+','AB-','O+','O-')),
            city              TEXT,
            message           TEXT,
            status            TEXT NOT NULL DEFAULT 'pending' CHECK(status IN ('pending','fulfilled','cancelled')),
            created_at        TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
    ");

    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO admins (email, password) VALUES (?, ?)");
    $stmt->execute(['admin@bloodbank.com', $hash]);
}
