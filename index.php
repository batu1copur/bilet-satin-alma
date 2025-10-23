<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$from = '';
$to = '';
$date = date('Y-m-d');

if(isset($_GET['from'])) {
    $from = $_GET['from'];
}
if(isset($_GET['to'])) {
    $to = $_GET['to'];
}
if(isset($_GET['date'])) {
    $date = $_GET['date'];
}

$trips = [];
if ($from != '' || $to != '' || $date != '') {
    $sql = "SELECT t.*, c.name as company_name FROM trips t JOIN companies c ON t.company_id = c.id WHERE 1=1";
    
    if ($from != '') {
        $from = htmlspecialchars($from);
        $sql .= " AND t.from_city LIKE '%" . $from . "%'";
    }
    if ($to != '') {
        $to = htmlspecialchars($to);
        $sql .= " AND t.to_city LIKE '%" . $to . "%'";
    }
    if ($date != '') {
        $date = htmlspecialchars($date);
        $sql .= " AND t.date = '" . $date . "'";
    }
    
    $sql .= " ORDER BY t.date, t.time";
    $result = $db->query($sql);
    $trips = $result->fetchAll();
    
    foreach($trips as $key => $trip) {
        $ticket_sql = "SELECT COUNT(*) as count FROM tickets WHERE trip_id = " . $trip['id'] . " AND status = 'active'";
        $ticket_result = $db->query($ticket_sql);
        $ticket_data = $ticket_result->fetch();
        $trips[$key]['sold_seats'] = $ticket_data['count'];
    }
}

include 'includes/header.php';
?>

<h2>Otobüs Bileti Ara</h2>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label>Nereden</label>
                <input type="text" name="from" class="form-control" value="<?= clean($from) ?>" placeholder="İstanbul">
            </div>
            <div class="col-md-3">
                <label>Nereye</label>
                <input type="text" name="to" class="form-control" value="<?= clean($to) ?>" placeholder="Ankara">
            </div>
            <div class="col-md-3">
                <label>Tarih</label>
                <input type="date" name="date" class="form-control" value="<?= clean($date) ?>" required>
            </div>
            <div class="col-md-3">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">Sefer Ara</button>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($trips)): ?>
    <h3>Bulunan Seferler (<?= count($trips) ?>)</h3>
    <div class="row">
        <?php foreach ($trips as $trip): ?>
            <div class="col-md-6 mb-3">
                <div class="card trip-card">
                    <div class="card-body">
                        <h5 class="card-title"><?= clean($trip['company_name']) ?></h5>
                        <p class="mb-1"><strong><?= clean($trip['from_city']) ?></strong> → <strong><?= clean($trip['to_city']) ?></strong></p>
                        <p class="mb-1">📅 <?= date('d.m.Y', strtotime($trip['date'])) ?> | 🕐 <?= substr($trip['time'], 0, 5) ?></p>
                        <p class="mb-1">💺 Boş Koltuk: <?= $trip['total_seats'] - $trip['sold_seats'] ?> / <?= $trip['total_seats'] ?></p>
                        <p class="mb-3"><strong class="text-success"><?= number_format($trip['price'], 2) ?> ₺</strong></p>
                        
                        <?php if (isUser()): ?>
                            <?php if ($trip['total_seats'] - $trip['sold_seats'] > 0): ?>
                                <a href="user/buy-ticket.php?trip_id=<?= $trip['id'] ?>" class="btn btn-primary">Bilet Al</a>
                            <?php else: ?>
                                <button class="btn btn-secondary" disabled>Dolu</button>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-warning">Bilet Almak İçin Giriş Yapın</a>
                        <?php endif; ?>
                        
                        <a href="trip-details.php?id=<?= $trip['id'] ?>" class="btn btn-outline-primary">Detaylar</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && ($from || $to)): ?>
    <div class="alert alert-info">Sefer bulunamadı. Lütfen farklı kriterler deneyin.</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
