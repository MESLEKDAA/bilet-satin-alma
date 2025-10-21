<?php

require_once 'auth_check.php';
require_role('company');

require_once 'db.php';

$trip_id = $_GET['id'] ?? null;
$company_id = $_SESSION['company_id'];

if(!$trip_id) {
    die('Sefer id hatası');
}

try{
    $stmt = $pdo -> prepare("DELETE FROM Trips WHERE id = ? AND company_id = ?");
    $stmt -> execute ([$trip_id, $company_id]);

    header('Location: /company_panel.php');
    exit();
}catch (PDOException $e){

    die("Hata" . $e.getMessage());
}
