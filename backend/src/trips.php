<?php

require_once 'header.php';
require_once 'db.php';


$departure_city = $_GET['departure_city'] ?? '';
$destination_city = $_GET['destination_city'] ?? '';


$sql = "SELECT T.*, B.name as company_name FROM Trips T JOIN Bus_Company B ON T.company_id = B.id WHERE 1=1";
$params = [];


if (!empty($departure_city)) {
    $sql .= " AND T.departure_city LIKE ?";
    $params[] = '%' . $departure_city . '%';
}
if (!empty($destination_city)) {
    $sql .= " AND T.destination_city LIKE ?";
    $params[] = '%' . $destination_city . '%';
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<div class="container">
    <h1>Sefer Arama Sonuçları</h1>
    
    <?php if (count($trips) > 0): ?>
        <?php foreach ($trips as $trip): ?>
            <a href = "/trip_details.php?id=<?php echo $trip['id']; ?>" class="trip-link">
            <div class="trip-card" style="background: white; padding: 1.5rem; margin-bottom: 1rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center;">
                <div class="trip-info" style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <div class="trip-route" style="font-size: 1.2rem; font-weight: bold;">
                        <?php echo htmlspecialchars($trip['departure_city']); ?> &rarr; <?php echo htmlspecialchars($trip['destination_city']); ?>
                    </div>
                    <div class="trip-details" style="color: #555;">
                        Kalkış: <?php echo date('d M Y, H:i', strtotime($trip['departure_time'])); ?>
                    </div>
                    <div class="trip-company" style="color: #555;">
                        Firma: <?php echo htmlspecialchars($trip['company_name']); ?>
                    </div>
                </div>
                <div class="trip-price" style="font-size: 1.5rem; font-weight: bold; color: #28a745;">
                    <?php echo htmlspecialchars($trip['price']); ?> TL
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-results" style="text-align: center; background: white; padding: 2rem; border-radius: 8px;">
            <p>Aradığınız kriterlere uygun sefer bulunamadı.</p>
        </div>
    <?php endif; ?>
</div>

<?php

require_once 'footer.php'; 
?>