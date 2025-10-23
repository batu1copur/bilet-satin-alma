<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$trip_id = $_GET['id'] ?? 0;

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

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Sefer Detayları</h4>
            </div>
            <div class="card-body">
                <h5><?= clean($trip['company_name']) ?></h5>
                <hr>
                <p><strong>Kalkış:</strong> <?= clean($trip['from_city']) ?></p>
                <p><strong>Varış:</strong> <?= clean($trip['to_city']) ?></p>
                <p><strong>Tarih:</strong> <?= date('d.m.Y', strtotime($trip['date'])) ?></p>
                <p><strong>Saat:</strong> <?= substr($trip['time'], 0, 5) ?></p>
                <p><strong>Fiyat:</strong> <span class="text-success"><?= number_format($trip['price'], 2) ?> ₺</span></p>
                <p><strong>Toplam Koltuk:</strong> <?= $trip['total_seats'] ?></p>
                <p><strong>Dolu Koltuk:</strong> <?= $trip['sold_seats'] ?></p>
                <p><strong>Boş Koltuk:</strong> <?= $trip['total_seats'] - $trip['sold_seats'] ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Koltuk Durumu</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-success">Boş</span>
                    <span class="badge bg-danger">Dolu</span>
                </div>
                <div class="text-center">
                    <?php for ($i = 1; $i <= $trip['total_seats']; $i++): ?>
                        <div class="seat <?= in_array($i, $occupied_seats) ? 'occupied' : '' ?>" style="display: inline-block;">
                            <?= $i ?>
                        </div>
                        <?php if ($i % 4 == 0): ?><br><?php endif; ?>
                    <?php endfor; ?>
                </div>
                
                <?php if (isUser()): ?>
                    <?php if ($trip['total_seats'] - $trip['sold_seats'] > 0): ?>
                        <a href="user/buy-ticket.php?trip_id=<?= $trip['id'] ?>" class="btn btn-primary w-100 mt-3">Bilet Al</a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 mt-3" disabled>Dolu</button>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-warning w-100 mt-3">Bilet Almak İçin Giriş Yapın</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
