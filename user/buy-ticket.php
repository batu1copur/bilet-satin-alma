<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('user');

$trip_id = $_GET['trip_id'] ?? 0;

$stmt = $db->prepare("SELECT t.*, c.name as company_name,
       (SELECT COUNT(*) FROM tickets WHERE trip_id = t.id AND status = 'active') as sold_seats
       FROM trips t 
       JOIN companies c ON t.company_id = c.id 
       WHERE t.id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch();

if (!$trip) {
    setMessage('error', 'Sefer bulunamadı');
    redirect('index.php');
}

$stmt = $db->prepare("SELECT seat_number FROM tickets WHERE trip_id = ? AND status = 'active'");
$stmt->execute([$trip_id]);
$occupied_seats = $stmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $seat = (int)$_POST['seat_number'];
    $coupon_code = htmlspecialchars($_POST['coupon_code']);
    
    $check_seat = false;
    foreach($occupied_seats as $occupied) {
        if($occupied == $seat) {
            $check_seat = true;
        }
    }
    
    if ($check_seat) {
        $_SESSION['error'] = 'Bu koltuk dolu';
    } else {
        $price = $trip['price'];
        $discount = 0;
        
        if ($coupon_code != '') {
            $coupon_sql = "SELECT * FROM coupons WHERE code = '$coupon_code' AND (company_id = " . $trip['company_id'] . " OR company_id IS NULL) AND used_count < usage_limit";
            $coupon_result = $db->query($coupon_sql);
            $coupon = $coupon_result->fetch();
            
            if ($coupon) {
                $discount = $coupon['discount'];
                $price = $price - ($price * $discount / 100);
                $update_coupon = "UPDATE coupons SET used_count = used_count + 1 WHERE id = " . (int)$coupon['id'];
                $db->exec($update_coupon);
            } else {
                $_SESSION['error'] = 'Geçersiz kupon kodu';
                header('Location: buy-ticket.php?trip_id=' . $trip_id);
                exit;
            }
        }
        
        if ($_SESSION['balance'] < $price) {
            $_SESSION['error'] = 'Yetersiz bakiye';
        } else {
            $user_id = (int)$_SESSION['user_id'];
            $trip_id = (int)$trip_id;
            $insert_sql = "INSERT INTO tickets (user_id, trip_id, seat_number, price) VALUES ($user_id, $trip_id, $seat, $price)";
            $db->exec($insert_sql);
            
            $update_balance = "UPDATE users SET balance = balance - $price WHERE id = $user_id";
            $db->exec($update_balance);
            
            $_SESSION['balance'] = $_SESSION['balance'] - $price;
            
            $_SESSION['success'] = 'Bilet başarıyla satın alındı!';
            header('Location: ' . BASE_URL . 'user/my-tickets.php');
            exit;
        }
    }
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Bilet Satın Al</h4>
            </div>
            <div class="card-body">
                <h5><?= clean($trip['company_name']) ?></h5>
                <p><?= clean($trip['from_city']) ?> → <?= clean($trip['to_city']) ?></p>
                <p><?= date('d.m.Y', strtotime($trip['date'])) ?> | <?= substr($trip['time'], 0, 5) ?></p>
                <p><strong>Fiyat:</strong> <?= number_format($trip['price'], 2) ?> ₺</p>
                <p><strong>Bakiyeniz:</strong> <?= number_format($_SESSION['balance'], 2) ?> ₺</p>
                
                <form method="POST" id="ticketForm">
                    <div class="mb-3">
                        <label>Koltuk Seçin</label>
                        <div class="text-center p-3 border rounded">
                            <?php for ($i = 1; $i <= $trip['total_seats']; $i++): ?>
                                <?php $occupied = in_array($i, $occupied_seats); ?>
                                <input type="radio" name="seat_number" value="<?= $i ?>" id="seat<?= $i ?>" 
                                       <?= $occupied ? 'disabled' : '' ?> required style="display:none">
                                <label for="seat<?= $i ?>" class="seat <?= $occupied ? 'occupied' : '' ?>" 
                                       onclick="<?= !$occupied ? 'selectSeat(this)' : '' ?>">
                                    <?= $i ?>
                                </label>
                                <?php if ($i % 4 == 0): ?><br><?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label>Kupon Kodu (Opsiyonel)</label>
                        <input type="text" name="coupon_code" class="form-control" placeholder="İndirim kodu">
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">Satın Al</button>
                    <a href="../index.php" class="btn btn-secondary w-100 mt-2">İptal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function selectSeat(element) {
    document.querySelectorAll('.seat:not(.occupied)').forEach(s => s.classList.remove('selected'));
    element.classList.add('selected');
}
</script>

<?php include '../includes/footer.php'; ?>
