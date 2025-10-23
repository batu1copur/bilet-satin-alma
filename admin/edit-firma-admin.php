<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

$admin_id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND role = 'firma_admin'");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

if (!$admin) {
    setMessage('error', 'Firma admin bulunamadı');
    redirect('admin/firma-admins.php');
}

$companies = $db->query("SELECT * FROM companies")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email']);
    $company_id = $_POST['company_id'];
    $new_password = $_POST['new_password'];
    
    try {
        $db->beginTransaction();
        
        $stmt = $db->prepare("UPDATE users SET email = ?, company_id = ? WHERE id = ?");
        $stmt->execute([$email, $company_id, $admin_id]);
        
        if ($new_password) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed, $admin_id]);
        }
        
        $db->commit();
        setMessage('success', 'Firma admin güncellendi');
        redirect('admin/firma-admins.php');
    } catch(Exception $e) {
        $db->rollBack();
        setMessage('error', 'Güncelleme başarısız');
    }
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Firma Admin Düzenle</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Kullanıcı Adı</label>
                        <input type="text" class="form-control" value="<?= clean($admin['username']) ?>" disabled>
                        <small class="text-muted">Kullanıcı adı değiştirilemez</small>
                    </div>
                    
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= clean($admin['email']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Firma</label>
                        <select name="company_id" class="form-control" required>
                            <option value="">Firma Seçin</option>
                            <?php foreach ($companies as $company): ?>
                                <option value="<?= $company['id'] ?>" <?= $admin['company_id'] == $company['id'] ? 'selected' : '' ?>>
                                    <?= clean($company['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <hr>
                    <h6>Şifre Değiştir (Opsiyonel)</h6>
                    
                    <div class="mb-3">
                        <label>Yeni Şifre</label>
                        <input type="password" name="new_password" class="form-control" minlength="6">
                        <small class="text-muted">Boş bırakırsanız şifre değişmez</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Güncelle</button>
                    <a href="firma-admins.php" class="btn btn-secondary w-100 mt-2">İptal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
