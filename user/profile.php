<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('user');

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Hesap Bilgilerim</h4>
            </div>
            <div class="card-body">
                <p><strong>Kullanıcı Adı:</strong> <?= clean($user['username']) ?></p>
                <p><strong>Email:</strong> <?= clean($user['email']) ?></p>
                <p><strong>Bakiye:</strong> <span class="text-success"><?= number_format($user['balance'], 2) ?> ₺</span></p>
                <p><strong>Kayıt Tarihi:</strong> <?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Hızlı İşlemler</h4>
            </div>
            <div class="card-body">
                <a href="my-tickets.php" class="btn btn-primary w-100 mb-2">Biletlerim</a>
                <a href="../index.php" class="btn btn-success w-100 mb-2">Yeni Bilet Al</a>
                <a href="add-balance.php" class="btn btn-warning w-100 mb-2">Bakiye Yükle</a>
                <a href="edit-profile.php" class="btn btn-info w-100 mb-2">Profil Düzenle</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
