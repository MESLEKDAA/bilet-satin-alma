<?php


$db_path = __DIR__ . '/database/bilet_sistemi.sqlite';

try {
    
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

 
    $pdo->exec('PRAGMA foreign_keys = ON;');

} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}