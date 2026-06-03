<?php
define('DB_PATH', __DIR__ . '/../data/blood_bank.sqlite');

function getConnection(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $isNew = !file_exists(DB_PATH);
    if (!is_dir(dirname(DB_PATH))) mkdir(dirname(DB_PATH), 0775, true);
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    if ($isNew) {
        require_once __DIR__ . '/schema.php';
        initSchema($pdo);
    }
    return $pdo;
}

function bloodGroups(): array {
    return ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
}
