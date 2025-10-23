<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

$stats = [
    'companies' => $db->query("SELECT COUNT(*) FROM companies")->fetchColumn(),
    'trips' => $db->query("SELECT COUNT(*) FROM trips")->fetchColumn(),
    'users' => $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
    'tickets' => $db->query("SELECT COUNT(*) FROM tickets WHERE status = 'active'")->fetchColumn(),
    'revenue' => $db->query("SELECT COALESCE(SUM(price), 0) FROM tickets WHERE status = 'active'")->fetchColumn(),
    'cancelled' => $db->query("SELECT COUNT(*) FROM tickets WHERE status = 'cancelled'")->fetchColumn(),
];

$recent_tickets = $db->query("SELECT t.*, u.username, tr.from_city, tr.to_city, c.name as company_name 
                               FROM tickets t 
                               JOIN users u ON t.user_id = u.id 
                               JOIN trips tr ON t.trip_id = tr.id 
                               JOIN companies c ON tr.company_id = c.id 
                               WHERE t.status = 'active' 
                               ORDER BY t.created_at DESC LIMIT 10")->fetchAll();

include '../includes/header.php';
?>

<h2>Admin Paneli</h2>

<div class="row mb-4">
    <div class="col-md-2">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6>Firmalar</h6>
                <h3><?= $stats['companies'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6>Seferler</h6>
                <h3><?= $stats['trips'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h6>Kullanıcılar</h6>
                <h3><?= $stats['users'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h6>Aktif Bilet</h6>
                <h3><?= $stats['tickets'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h6>İptal Edilen</h6>
                <h3><?= $stats['cancelled'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-dark">
            <div class="card-body">
                <h6>Toplam Gelir</h6>
                <h3><?= number_format($stats['revenue'], 0) ?> ₺</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5>Firma Yönetimi</h5>
                <p>Otobüs firmalarını yönetin</p>
                <a href="companies.php" class="btn btn-primary">Firmaları Yönet</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5>Firma Admin Yönetimi</h5>
                <p>Firma yetkililerini yönetin</p>
                <a href="firma-admins.php" class="btn btn-primary">Yöneticileri Yönet</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5>Kupon Yönetimi</h5>
                <p>Global kuponları yönetin</p>
                <a href="coupons.php" class="btn btn-primary">Kuponları Yönet</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Son Satılan Biletler</h5>
    </div>
    <div class="card-body">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Kullanıcı</th>
                    <th>Güzergah</th>
                    <th>Firma</th>
                    <th>Koltuk</th>
                    <th>Fiyat</th>
                    <th>Tarih</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_tickets as $ticket): ?>
                <tr>
                    <td><?= clean($ticket['username']) ?></td>
                    <td><?= clean($ticket['from_city']) ?> → <?= clean($ticket['to_city']) ?></td>
                    <td><?= clean($ticket['company_name']) ?></td>
                    <td><?= $ticket['seat_number'] ?></td>
                    <td><?= number_format($ticket['price'], 2) ?> ₺</td>
                    <td><?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
