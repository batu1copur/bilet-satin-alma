<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('user');

$stmt = $db->prepare("SELECT t.*, tr.*, c.name as company_name, tr.from_city, tr.to_city, tr.date, tr.time
                      FROM tickets t
                      JOIN trips tr ON t.trip_id = tr.id
                      JOIN companies c ON tr.company_id = c.id
                      WHERE t.user_id = ?
                      ORDER BY tr.date DESC, tr.time DESC");
$stmt->execute([$_SESSION['user_id']]);
$tickets = $stmt->fetchAll();

include '../includes/header.php';
?>

<h2>Biletlerim</h2>

<?php if (empty($tickets)): ?>
    <div class="alert alert-info">Henüz biletiniz yok. <a href="../index.php">Sefer ara</a></div>
<?php else: ?>
    <div class="row">
        <?php foreach ($tickets as $ticket): ?>
            <?php
            $trip_datetime = strtotime($ticket['date'] . ' ' . $ticket['time']);
            $can_cancel = ($trip_datetime - time()) > 3600 && $ticket['status'] === 'active';
            ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5><?= clean($ticket['company_name']) ?></h5>
                        <p><strong><?= clean($ticket['from_city']) ?></strong> → <strong><?= clean($ticket['to_city']) ?></strong></p>
                        <p>📅 <?= date('d.m.Y', strtotime($ticket['date'])) ?> | 🕐 <?= substr($ticket['time'], 0, 5) ?></p>
                        <p>💺 Koltuk: <strong><?= $ticket['seat_number'] ?></strong></p>
                        <p>💰 Fiyat: <strong><?= number_format($ticket['price'], 2) ?> ₺</strong></p>
                        <p>Durum: 
                            <?php if ($ticket['status'] === 'active'): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">İptal Edildi</span>
                            <?php endif; ?>
                        </p>
                        
                        <?php if ($ticket['status'] === 'active'): ?>
                            <a href="download-ticket.php?id=<?= $ticket['id'] ?>" class="btn btn-primary btn-sm">PDF İndir</a>
                            <?php if ($can_cancel): ?>
                                <a href="cancel-ticket.php?id=<?= $ticket['id'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Bileti iptal etmek istediğinize emin misiniz?')">İptal Et</a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>İptal Edilemez</button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
