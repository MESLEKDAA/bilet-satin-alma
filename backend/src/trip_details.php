<?php 


require_once 'header.php';
require_once 'db.php';

$trip_id = $_GET['id'] ?? null;

if(!$trip_id) {
    die("Geçersiz id değeri");
}


$stmt = $pdo -> prepare("SELECT T.*, B.name as company_name FROM Trips T JOIN Bus_Company B ON  T.company_id = B.id WHERE T.id = ?");
$stmt -> execute([$trip_id]);
$trip = $stmt -> fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    die("Sefer bulunamadı!");
}

$stmt_seats = $pdo -> prepare("SELECT BS.seat_number FROM Booked_Seats BS 
     JOIN Tickets T ON BS.ticket_id = T.id 
     WHERE T.trip_id = ? AND T.status = 'active'");

$stmt_seats -> execute([$trip_id]);
$booked_seats = $stmt_seats -> fetchAll(PDO::FETCH_COLUMN);
?>

<style>
    
    .bus-layout { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; max-width: 300px; margin: 2rem auto; padding: 1rem; background: #f0f2f5; border-radius: 8px; }
    .seat { width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; background: #fff; border: 1px solid #ccc; border-radius: 5px; cursor: pointer; user-select: none; }
    .seat.disabled { background: #e0e0e0; color: #999; cursor: not-allowed; }
    .seat.selected { background: #28a745; color: white; border-color: #218838; }
    .aisle { grid-column: 3; } 
    .purchase-section { text-align: center; }
    .price-display { font-size: 1.5rem; font-weight: bold; margin: 1rem 0; }
</style>

<div class = "container">
    <h1>Sefer Detayları ve Koltuk Seçimi</h1>
    <div class = "trip-card" style ="margin-bottom: 2rem;">
        <div class="trip-info">
            <div class="trip-route" style="font-size: 1.5rem; font-weight: bold;"><?php echo htmlspecialchars($trip['departure_city']); ?> &rarr; <?php echo htmlspecialchars($trip['destination_city']); ?></div>
            <div class="trip-details">Firma: <?php echo htmlspecialchars($trip['company_name']); ?></div>
            <div class = "trip-details">Kalkış: <?php echo date('d M Y, H:i', strtotime($trip['departure_time'])); ?></div>
            <div class = "trip-details">Tek Koltuk Fiyatı: <strong> <?php echo htmlspecialchars($trip['price']); ?> TL </strong></div>
</div>
</div>

<h2 style="text-align:center;">Lütfen Koltuk Seçiniz</h2>

<div class="bus-layout">
        <?php for ($i = 1; $i <= $trip['capacity']; $i++): ?>
            <?php
                $seat_class = 'seat';
                if (in_array($i, $booked_seats)) {
                    $seat_class .= ' disabled'; 
                }
            ?>
            <div class="<?php echo $seat_class; ?>" data-seat-number="<?php echo $i; ?>">
                <?php echo $i; ?>
            </div>
            <?php if ($i % 4 == 2):  ?>
                <div class="aisle"></div>
            <?php endif; ?>
        <?php endfor; ?>
    </div>

    <div class="purchase-section">
        <form action="/handle_purchase.php" method="POST">
            <input type="hidden" name="trip_id" value="<?php echo htmlspecialchars($trip['id']); ?>">
            <input type="hidden" name="selected_seats" id="selected_seats_input" value="">
            
            <div class="price-display">
                Toplam Tutar: <span id="total-price">0</span> TL
            </div>
            
            <div class="form-group">
                <label for="coupon_code">İndirim Kuponu (varsa):</label>
                <input type="text" name="coupon_code" id="coupon_code" placeholder="Kupon Kodunu Girin">
            </div>

            <?php if (isset($_SESSION['user_id'])): ?>
                <button type="submit" id="buy-button" disabled>Satın Al</button>
            <?php else: ?>
                <p>Bilet satın almak için lütfen <a href="/login.php">giriş yapın</a>.</p>
            <?php endif; ?>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const seatsContainer = document.querySelector('.bus-layout');
    const selectedSeatsInput = document.getElementById('selected_seats_input');
    const totalPriceDisplay = document.getElementById('total-price');
    const buyButton = document.getElementById('buy-button');
    const seatPrice = <?php echo $trip['price']; ?>;
    
    let selectedSeats = [];

    seatsContainer.addEventListener('click', function(e) {
        const seat = e.target;
        if (seat.classList.contains('seat') && !seat.classList.contains('disabled')) {
            seat.classList.toggle('selected');
            const seatNumber = seat.dataset.seatNumber;

            if (seat.classList.contains('selected')) {
                
                selectedSeats.push(seatNumber);
            } else {
                
                selectedSeats = selectedSeats.filter(s => s !== seatNumber);
            }

            updateSelection();
        }
    });

    function updateSelection() {
        
        selectedSeatsInput.value = selectedSeats.join(',');
        
        const totalPrice = selectedSeats.length * seatPrice;
        totalPriceDisplay.textContent = totalPrice;

        
        if (buyButton) {
            buyButton.disabled = selectedSeats.length === 0;
        }
    }
});
</script>

<?php require_once 'footer.php'; ?>