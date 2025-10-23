<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('firma_admin');

$trip_id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT * FROM trips WHERE id = ? AND company_id = ?");
$stmt->execute([$trip_id, $_SESSION['company_id']]);
$trip = $stmt->fetch();

if (!$trip) {
    setMessage('error', 'Sefer bulunamadı');
    redirect('firma/trips.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("UPDATE trips SET from_city = ?, to_city = ?, date = ?, time = ?, price = ?, total_seats = ? WHERE id = ? AND company_id = ?");
    $stmt->execute([
        clean($_POST['from_city']),
        clean($_POST['to_city']),
        $_POST['date'],
        $_POST['time'],
        $_POST['price'],
        $_POST['total_seats'],
        $trip_id,
        $_SESSION['company_id']
    ]);
    
    setMessage('success', 'Sefer güncellendi');
    redirect('firma/trips.php');
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Sefer Düzenle</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Nereden</label>
                            <input type="text" name="from_city" class="form-control" value="<?= clean($trip['from_city']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Nereye</label>
                            <input type="text" name="to_city" class="form-control" value="<?= clean($trip['to_city']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Tarih</label>
                            <input type="date" name="date" class="form-control" value="<?= $trip['date'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Saat</label>
                            <input type="time" name="time" class="form-control" value="<?= $trip['time'] ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Fiyat (₺)</label>
                            <input type="number" name="price" class="form-control" value="<?= $trip['price'] ?>" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label>Toplam Koltuk</label>
                            <input type="number" name="total_seats" class="form-control" value="<?= $trip['total_seats'] ?>" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Güncelle</button>
                    <a href="trips.php" class="btn btn-secondary w-100 mt-2">İptal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
