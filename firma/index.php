<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('firma_admin');

$company_id = $_SESSION['company_id'];

$stats = [
    'trips' => $db->query("SELECT COUNT(*) FROM trips WHERE company_id = $company_id")->fetchColumn(),
    'tickets' => $db->query("SELECT COUNT(*) FROM tickets t JOIN trips tr ON t.trip_id = tr.id WHERE tr.company_id = $company_id AND t.status = 'active'")->fetchColumn(),
    'coupons' => $db->query("SELECT COUNT(*) FROM coupons WHERE company_id = $company_id")->fetchColumn(),
    'revenue' => $db->query("SELECT COALESCE(SUM(t.price), 0) FROM tickets t JOIN trips tr ON t.trip_id = tr.id WHERE tr.company_id = $company_id AND t.status = 'active'")->fetchColumn(),
];

$recent_trips = $db->query("SELECT t.*, (SELECT COUNT(*) FROM tickets WHERE trip_id = t.id AND status = 'active') as sold_seats 
                            FROM trips t WHERE company_id = $company_id ORDER BY date DESC, time DESC LIMIT 10")->fetchAll();

include '../includes/header.php';
?>

<h2>Firma Admin Paneli</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6>Seferlerim</h6>
                <h3><?= $stats['trips'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6>Satılan Biletler</h6>
                <h3><?= $stats['tickets'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h6>Kuponlarım</h6>
                <h3><?= $stats['coupons'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-dark">
            <div class="card-body">
                <h6>Toplam Gelir</h6>
                <h3><?= number_format($stats['revenue'], 0) ?> ₺</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h5>Sefer Yönetimi</h5>
                <p>Seferlerinizi ekleyin, düzenleyin veya silin</p>
                <a href="trips.php" class="btn btn-primary">Seferleri Yönet</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h5>Kupon Yönetimi</h5>
                <p>Firmanıza özel indirim kuponları oluşturun</p>
                <a href="coupons.php" class="btn btn-primary">Kuponları Yönet</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Son Eklenen Seferler</h5>
    </div>
    <div class="card-body">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Güzergah</th>
                    <th>Tarih</th>
                    <th>Saat</th>
                    <th>Fiyat</th>
                    <th>Doluluk</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_trips as $trip): ?>
                <tr>
                    <td><?= clean($trip['from_city']) ?> → <?= clean($trip['to_city']) ?></td>
                    <td><?= date('d.m.Y', strtotime($trip['date'])) ?></td>
                    <td><?= substr($trip['time'], 0, 5) ?></td>
                    <td><?= number_format($trip['price'], 2) ?> ₺</td>
                    <td><?= $trip['sold_seats'] ?> / <?= $trip['total_seats'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
