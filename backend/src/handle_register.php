<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Not Allowed Method");
}

$full_name = test_input($_POST['full_name']);
$email = test_input($_POST['email']);
$password = test_input($_POST['password']);
$role = 'user'; 

$hashed_password = password_hash($password, PASSWORD_BCRYPT);

require_once 'db.php';



$stmt = $pdo -> prepare("SELECT id FROM User WHERE email = ?");
$stmt ->execute([$email]);
if ($stmt -> fetch()) {
    die ('Bu e posta adresi kullanılyor.');
}

try{
    $id = uniqid('user_', true);

    $stmt = $pdo->prepare("INSERT INTO User (id, full_name, email, role, password) VALUES (?, ?, ?, ?, ?)");

    $stmt ->execute([$id, $full_name, $email, $role, $hashed_password]);

    echo "kayıt başarılı. <a href = '/login.html'>Giriş Yap</a>";
}

catch (PDOException $e) {
    die("Veritabanı hatası: " . $e ->getMessage());
}


function test_input($data) {

    $data = trim($data);

    $data = stripslashes($data);

    $data = htmlspecialchars($data);

    return $data;
}