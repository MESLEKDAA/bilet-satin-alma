<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code (405);
    die("not allowed methot");

}

$email = $_POST['email'];
$password = $_POST['password'];

require_once 'db.php';

$stmt = $pdo -> prepare("SELECT id, full_name, role, password, company_id, balance FROM User WHERE email = ?");
$stmt -> execute([$email]);
$user = $stmt -> fetch(PDO::FETCH_ASSOC);


if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['company_id'] = $user['company_id'];
    $_SESSION['balance'] = $user['balance'];

    header("Location: /index.php");

    exit();
}
else {
    die('Email veya Parola hatalı <a href=/login.html>Tekrar Dene</a>');
}