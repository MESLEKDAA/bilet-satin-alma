<?php 

require_once 'auth_check.php';
require_role('user');

require_once 'header.php';
require_once 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo -> prepare("SELECT
        T.id as ticket_id,
        T.total_price,
        T.created_at as purchase_date,
        Tr.departure_city,
        Tr.destination_city,
        Tr.departure_time,
        BC.name as company_name,
        GROUP_CONCAT(BS.seat_number) as seat_numbers
     FROM Tickets T
     JOIN Trips Tr ON T.trip_id = Tr.id
     JOIN Bus_Company BC ON Tr.company_id = BC.id
     JOIN Booked_Seats BS ON T.id = BS.ticket_id
     WHERE T.user_id = ? AND T.status = 'active'
     GROUP BY T.id
     ORDER BY Tr.departure_time DESC");
$stmt -> execute([$user_id]);
$tickets = $stmt -> fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>Aktif Biletlerim</h1>

    <?php if (count($tickets) > 0): ?>
        <?php foreach ($tickets as $ticket): ?>
            <div class="trip-card" style="background: white; padding: 1.5rem; margin-bottom: 1rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div class="trip-info" style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <div style="font-size: 1.2rem; font-weight: bold;">
                            <?php echo htmlspecialchars($ticket['departure_city']); ?> &rarr; <?php echo htmlspecialchars($ticket['destination_city']); ?>
                        </div>
                        <div style="color: #555;">Firma: <?php echo htmlspecialchars($ticket['company_name']); ?></div>
                        <div style="color: #555;">Kalkış: <?php echo date('d M Y, H:i', strtotime($ticket['departure_time'])); ?></div>
                        <div style="color: #555;">Koltuk No: <strong><?php echo htmlspecialchars($ticket['seat_numbers']); ?></strong></div>
                        <div style="color: #555;">Ödenen Tutar: <?php echo htmlspecialchars($ticket['total_price']); ?> TL</div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; text-align: right;">
                        <a href="/download_pdf.php?id=<?php echo $ticket['ticket_id']; ?>" class="button secondary">PDF İndir</a>
                        <?php
                          
                            $departure_time = new DateTime($ticket['departure_time']);
                            $now = new DateTime();
                           
                            if ($departure_time > $now) {
                                $interval = $now->diff($departure_time);
                                $hours_until_departure = ($interval->days * 24) + $interval->h;

                                if ($hours_until_departure >= 1) {
                                    echo '<a href="/cancel_ticket.php?id='.$ticket['ticket_id'].'" class="button" style="background-color: #dc3545;" onclick="return confirm(\'Bu bileti iptal etmek istediğinize emin misiniz? Ücret iadesi yapılacaktır.\');">İptal Et</a>';
                                }
                            }
                        ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-results" style="text-align: center; background: white; padding: 2rem; border-radius: 8px;">
            <p>Hiç aktif biletiniz bulunmamaktadır.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>