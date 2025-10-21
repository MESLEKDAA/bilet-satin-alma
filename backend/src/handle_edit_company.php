<?php

require_once 'auth_check.php';
require_role('admin');

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Not Allowed Method");
}


require_once 'db.php';


$company_name = $_POST['company_name'] ?? '';
$company_id = $_POST['id'] ?? '';


if(empty($company_id) || empty($company_name)) {
    die("Eksik Firma Bilgisi");
}

try {

    $stmt = $pdo -> prepare("UPDATE Bus_Company SET name = ? WHERE id = ?");
    $stmt -> execute([$company_name, $company_id]);
    header('Location: /admin_panel.php');
    exit();
} catch(PDOException $e) {
    die("Hata oluştu" . $e -> getMessage());
}