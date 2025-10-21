<?php

require_once 'auth_check.php';
require_role('user');

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Not éllowed Méthod :))");
}

require_once 'db.php';

$trip_id = $_POST['trip_id'] ?? null;
$selected_seats_str = $_POST['selected_seats'] ?? '';
$coupon_code = trim($_POST['coupon_code'] ?? '');
$user_id = $_SESSION['user_id'];

$selected_seats = !empty($selected_seats_str) ? explode(',', $selected_seats_str) : [];

if(empty($trip_id) || empty($selected_seats)) {
    die("Sefer id si veya koltuk bilgisi eksik.");
}

try{
    $pdo -> beginTransaction();

    $stmt_trip = $pdo -> prepare("SELECT price, company_id FROM Trips WHERE id = ?");
    $stmt_trip -> execute([$trip_id]);
    $trip = $stmt_trip -> fetch(PDO::FETCH_ASSOC);

    $stmt_user = $pdo -> prepare("SELECT balance FROM User WHERE id = ?");
    $stmt_user -> execute([$user_id]);
    $user = $stmt_user -> fetch(PDO::FETCH_ASSOC);

    if(!$trip || !$user) {
        throw new Exception("Kullanıcı veya sefer bulunamadı");
    }

    $seat_price = $trip['price'];
    $user_balance = $user['balance'];
    $number_of_seats = count($selected_seats);
    $total_price = $seat_price * $number_of_seats;
    $trip_company_id = $trip['company_id'];
    $applied_discount = 0;

        if (!empty($coupon_code)) {
       
        $stmt_coupon = $pdo->prepare(
            "SELECT * FROM Coupons 
             WHERE code = ? 
             AND expire_date > datetime('now')
             AND usage_limit > 0
             AND (company_id IS NULL OR company_id = ?)"
        );
        $stmt_coupon->execute([$coupon_code, $trip_company_id]);
        $coupon = $stmt_coupon->fetch(PDO::FETCH_ASSOC);

        if ($coupon) {
            
            $applied_discount = $total_price * ($coupon['discount'] / 100);
            $total_price -= $applied_discount;

            
            $stmt_update_coupon = $pdo->prepare("UPDATE Coupons SET usage_limit = usage_limit - 1 WHERE id = ?");
            $stmt_update_coupon->execute([$coupon['id']]);
        } else {
           
            throw new Exception("Geçersiz veya bu sefer için uygun olmayan kupon kodu girdiniz.");
        }
    }

    if($user_balance < $total_price) {
        throw new Exception("Yetersiz bakiye");
    }


    $placeholders = rtrim(str_repeat('?,', count($selected_seats)), ',');
    $stmt_check_seats = $pdo -> prepare("SELECT BS.seat_number FROM Booked_Seats BS JOIN Tickets T ON BS.ticket_id = T.id WHERE T.trip_id = ? AND BS.seat_number IN ($placeholders)");
    $params = array_merge([$trip_id], $selected_seats);
    $stmt_check_seats -> execute($params);
    $allready_booked = $stmt_check_seats -> fetchAll(PDO::FETCH_COLUMN);

    if(count($allready_booked) > 0 ) {
        throw new Exception("Koltuk dolu" . implode(', ', $allready_booked));
    }

    $ticket_id = 'ticket_' . uniqid();
    $stmt_insert_ticket = $pdo -> prepare("INSERT INTO Tickets (id, trip_id, user_id, total_price) VALUES (?, ?, ?, ?)");
    $stmt_insert_ticket -> execute([$ticket_id, $trip_id, $user_id, $total_price]);

    $stmt_insert_seat = $pdo -> prepare("INSERT INTO Booked_Seats (id, ticket_id, seat_number) VALUES (?, ?, ?)");
    foreach($selected_seats as $seat) {
        $booked_seat_id = 'seat_' . uniqid();
        $stmt_insert_seat -> execute([$booked_seat_id, $ticket_id, $seat]);
    }


    $new_balance = $user_balance - $total_price;

    $stmt_update_balance = $pdo -> prepare("UPDATE User SET balance = ? WHERE id = ?");
    $stmt_update_balance -> execute([$new_balance, $user_id]);

    $pdo -> commit();

    $_SESSION['balance'] = $new_balance;

    header('Location: /my_tickets.php');
    exit();

    
} catch (Exception $e) {
    $pdo -> rollback();
    die("Bilet satin alma başarısız" . $e -> getMessage());
}