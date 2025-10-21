<?php

require_once 'auth_check.php';
require_role('admin');

require_once 'db.php';

$id = $_GET['id'] ?? '';

if(!$id) {
    die("Kullanıcı belirtilmedi");
}

try {
$stmt = $pdo->prepare("DELETE FROM User WHERE id = ?");
$stmt -> execute([$id]);
header('Location: /admin_panel.php');
exit();
} catch(PDOException $e) {
    die("Hata oluştu" . $e -> getMessage());
}
