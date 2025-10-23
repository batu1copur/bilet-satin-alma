<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('firma_admin');

$coupon_id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT * FROM coupons WHERE id = ? AND company_id = ?");
$stmt->execute([$coupon_id, $_SESSION['company_id']]);
$coupon = $stmt->fetch();

if (!$coupon) {
    setMessage('error', 'Kupon bulunamadı');
    redirect('firma/coupons.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("UPDATE coupons SET code = ?, discount = ?, usage_limit = ?, expires_at = ? WHERE id = ? AND company_id = ?");
    $stmt->execute([
        strtoupper(clean($_POST['code'])),
        $_POST['discount'],
        $_POST['usage_limit'],
        $_POST['expires_at'] ?: null,
        $coupon_id,
        $_SESSION['company_id']
    ]);
    
    setMessage('success', 'Kupon güncellendi');
    redirect('firma/coupons.php');
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Kupon Düzenle</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Kupon Kodu</label>
                        <input type="text" name="code" class="form-control" value="<?= clean($coupon['code']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>İndirim Oranı (%)</label>
                        <input type="number" name="discount" class="form-control" value="<?= $coupon['discount'] ?>" min="1" max="100" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Kullanım Limiti</label>
                        <input type="number" name="usage_limit" class="form-control" value="<?= $coupon['usage_limit'] ?>" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Son Kullanma Tarihi</label>
                        <input type="datetime-local" name="expires_at" class="form-control" value="<?= $coupon['expires_at'] ? date('Y-m-d\TH:i', strtotime($coupon['expires_at'])) : '' ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Güncelle</button>
                    <a href="coupons.php" class="btn btn-secondary w-100 mt-2">İptal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
