<?php

require_once 'auth_check.php';
require_role('admin');

require_once 'db.php';

$company_id = $_GET['id'] ?? null;

if (!$company_id) {
    die('Firma id belirtilmedi');
}

try{
    $stmt = $pdo -> prepare("DELETE FROM Bus_Company WHERE id = ?");
    $stmt -> execute([$company_id]);

    header('Location: /admin_panel.php');
    exit();
} catch (PDOException $e) {
    die("Hata oluştu " . $e -> getMessage());
}