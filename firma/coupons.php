<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('firma_admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $code = strtoupper(clean($_POST['code']));
        $discount = (int)$_POST['discount'];
        $usage_limit = (int)$_POST['usage_limit'];
        $expires_at = $_POST['expires_at'] ?: null;
        
        $stmt = $db->prepare("INSERT INTO coupons (code, discount, usage_limit, company_id, expires_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$code, $discount, $usage_limit, $_SESSION['company_id'], $expires_at]);
        setMessage('success', 'Kupon eklendi');
    } elseif (isset($_POST['delete'])) {
        $db->prepare("DELETE FROM coupons WHERE id = ? AND company_id = ?")->execute([$_POST['id'], $_SESSION['company_id']]);
        setMessage('success', 'Kupon silindi');
    }
    redirect('firma/coupons.php');
}

$coupons = $db->prepare("SELECT * FROM coupons WHERE company_id = ? ORDER BY created_at DESC");
$coupons->execute([$_SESSION['company_id']]);
$coupons = $coupons->fetchAll();

include '../includes/header.php';
?>

<h2>Kupon Yönetimi</h2>

<div class="card mb-4">
    <div class="card-header">
        <h5>Yeni Kupon Ekle</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="code" class="form-control" placeholder="Kupon Kodu" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="discount" class="form-control" placeholder="İndirim %" min="1" max="100" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="usage_limit" class="form-control" placeholder="Kullanım Limiti" value="100" required>
            </div>
            <div class="col-md-3">
                <input type="datetime-local" name="expires_at" class="form-control">
            </div>
            <div class="col-md-2">
                <button type="submit" name="add" class="btn btn-primary w-100">Ekle</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Kuponlarım (<?= count($coupons) ?>)</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Kod</th>
                    <th>İndirim</th>
                    <th>Kullanım</th>
                    <th>Son Kullanma</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($coupons as $coupon): ?>
                <tr>
                    <td><strong><?= clean($coupon['code']) ?></strong></td>
                    <td>%<?= $coupon['discount'] ?></td>
                    <td><?= $coupon['used_count'] ?> / <?= $coupon['usage_limit'] ?></td>
                    <td><?= $coupon['expires_at'] ? date('d.m.Y H:i', strtotime($coupon['expires_at'])) : 'Sınırsız' ?></td>
                    <td>
                        <a href="edit-coupon.php?id=<?= $coupon['id'] ?>" class="btn btn-warning btn-sm">Düzenle</a>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= $coupon['id'] ?>">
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
