<?php
require_once 'auth_check.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('İzin verilmeyen metot.');
}

require_once 'db.php';


$user_id = $_POST['id'] ?? '';
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$company_id = $_POST['company_id'] ?? '';

if (empty($user_id) || empty($full_name) || empty($email) || empty($company_id)) {
    die('Gerekli alanlar (Ad Soyad, E-posta, Firma) boş bırakılamaz.');
}

try {
   
    if (!empty($password)) {
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE User SET full_name = ?, email = ?, company_id = ?, password = ? WHERE id = ?";
        $params = [$full_name, $email, $company_id, $hashed_password, $user_id];
    } else {
       
        $sql = "UPDATE User SET full_name = ?, email = ?, company_id = ? WHERE id = ?";
        $params = [$full_name, $email, $company_id, $user_id];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header('Location: /admin_panel.php');
    exit();

} catch (PDOException $e) {
    die("Kullanıcı güncellenirken bir veritabanı hatası oluştu: " . $e->getMessage());
}