<?php

require_once 'auth_check.php';
require_role('admin');

if($_SERVER['REQUEST_METHOD'] !== 'POST') {

    die("Not Allowed Method Method");
}

require_once 'db.php';

$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$company_id = $_POST['company_id'] ?? '';

if (empty($full_name) || empty($email) || empty($password) || empty($company_id)) {
    die("Bütün alanları doldurmalısın");
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$user_id = 'user_' . uniqid();

$role = 'company';

try{

    $stmt = $pdo->prepare("SELECT id FROM User WHERE email = ?");
    $stmt -> execute([$email]);
    if ($stmt -> fetch()) {
        die("Bu email zaten kullanılıyor. <a href = '/add_company_id.php'>Geri Dön</a>");
    }

    $stmt = $pdo -> prepare("INSERT INTO User (id, full_name, email, role, password, company_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt -> execute([$user_id, $full_name, $email, $role, $hashed_password, $company_id]);

    header('Location: /admin_panel.php');
    exit();
} catch(PDOException $e) {
    die("Kullanıcı oluşturulurken bir hata oluştu" . $e -> getMessage());
}