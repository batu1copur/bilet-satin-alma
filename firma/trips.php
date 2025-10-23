<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('firma_admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $stmt = $db->prepare("INSERT INTO trips (company_id, from_city, to_city, date, time, price, total_seats) 
                             VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['company_id'],
            clean($_POST['from_city']),
            clean($_POST['to_city']),
            $_POST['date'],
            $_POST['time'],
            $_POST['price'],
            $_POST['total_seats']
        ]);
        setMessage('success', 'Sefer eklendi');
    } elseif (isset($_POST['delete'])) {
        $db->prepare("DELETE FROM trips WHERE id = ? AND company_id = ?")->execute([$_POST['id'], $_SESSION['company_id']]);
        setMessage('success', 'Sefer silindi');
    }
    redirect('firma/trips.php');
}

$trips = $db->prepare("SELECT t.*, (SELECT COUNT(*) FROM tickets WHERE trip_id = t.id AND status = 'active') as sold_seats 
                       FROM trips t WHERE company_id = ? ORDER BY date DESC, time DESC");
$trips->execute([$_SESSION['company_id']]);
$trips = $trips->fetchAll();

include '../includes/header.php';
?>

<h2>Sefer Yönetimi</h2>

<div class="card mb-4">
    <div class="card-header">
        <h5>Yeni Sefer Ekle</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-2">
                <input type="text" name="from_city" class="form-control" placeholder="Nereden" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="to_city" class="form-control" placeholder="Nereye" required>
            </div>
            <div class="col-md-2">
                <input type="date" name="date" class="form-control" required>
            </div>
            <div class="col-md-2">
                <input type="time" name="time" class="form-control" required>
            </div>
            <div class="col-md-1">
                <input type="number" name="price" class="form-control" placeholder="Fiyat" step="0.01" required>
            </div>
            <div class="col-md-1">
                <input type="number" name="total_seats" class="form-control" placeholder="Koltuk" value="40" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add" class="btn btn-primary w-100">Ekle</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Seferlerim (<?= count($trips) ?>)</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Güzergah</th>
                    <th>Tarih</th>
                    <th>Saat</th>
                    <th>Fiyat</th>
                    <th>Doluluk</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trips as $trip): ?>
                <tr>
                    <td><?= clean($trip['from_city']) ?> → <?= clean($trip['to_city']) ?></td>
                    <td><?= date('d.m.Y', strtotime($trip['date'])) ?></td>
                    <td><?= substr($trip['time'], 0, 5) ?></td>
                    <td><?= number_format($trip['price'], 2) ?> ₺</td>
                    <td><?= $trip['sold_seats'] ?> / <?= $trip['total_seats'] ?></td>
                    <td>
                        <a href="edit-trip.php?id=<?= $trip['id'] ?>" class="btn btn-warning btn-sm">Düzenle</a>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= $trip['id'] ?>">
                            <button type="submit" name="delete" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
