<?php

require_once 'auth_check.php';
require_role('user');

require_once 'db.php';

$ticket_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if(!$ticket_id) {
    die("bilet idsi bulunamadı");
}

try{
    $pdo ->beginTransaction();

    $stmt = $pdo -> prepare("SELECT T.user_id, T.total_price, Tr.departure_time 
         FROM Tickets T 
         JOIN Trips Tr ON T.trip_id = Tr.id 
         WHERE T.id = ? AND T.status = 'active'");
         $stmt -> execute([$ticket_id]);
         $ticket = $stmt -> fetch(PDO::FETCH_ASSOC);

         if(!$ticket) {
            throw new Exception("Bilet bulunamadı");
         }

         if($ticket['user_id'] !== $user_id) {
            throw new Exception("Yetkisiz erişim");
         }

         $departure_time = new DateTime($ticket['departure_time']);
         $now = new DateTime();
         
         if($departure_time < $now) {
            throw new Exception("Geçmiş bilet iptal edilemez.");
         }

         $interval = $now->diff($departure_time);
        $hours_until_departure = ($interval->days * 24) + $interval->h;
         if ($hours_until_departure < 1) {
        throw new Exception("Seferin kalkışına 1 saatten az kaldığı için bilet iptal edilemez.");
         }

         $refund_amount = $ticket['total_price'];
         $stmt_refund = $pdo -> prepare("UPDATE User SET balance = balance + ? WHERE id = ?");
         $stmt_refund -> execute([$refund_amount, $user_id]);

         $stmt_canceled = $pdo -> prepare("UPDATE Tickets SET status = 'canceled' WHERE id = ?");
         $stmt_canceled -> execute([$ticket_id]);

         $pdo -> commit();

         $_SESSION['balance'] += $refund_amount;
         
         header('Location: /my_tickets.php');
         exit();
        

} catch(Exception $e) {
    $pdo -> rollback();
    die("Beklenmedik bir hata oluştu" . $e -> getMessage()); 
}