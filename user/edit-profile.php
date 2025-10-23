<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('user');

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setMessage('error', 'Geçersiz email adresi');
    } elseif (!password_verify($current_password, $user['password'])) {
        setMessage('error', 'Mevcut şifre yanlış');
    } else {
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("UPDATE users SET email = ? WHERE id = ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            
            if ($new_password) {
                if ($new_password !== $confirm_password) {
                    throw new Exception('Yeni şifreler eşleşmiyor');
                }
                if (strlen($new_password) < 6) {
                    throw new Exception('Şifre en az 6 karakter olmalı');
                }
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed, $_SESSION['user_id']]);
            }
            
            $db->commit();
            setMessage('success', 'Profil güncellendi');
            redirect('user/profile.php');
        } catch(Exception $e) {
            $db->rollBack();
            setMessage('error', $e->getMessage());
        }
    }
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Profil Düzenle</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Kullanıcı Adı</label>
                        <input type="text" class="form-control" value="<?= clean($user['username']) ?>" disabled>
                        <small class="text-muted">Kullanıcı adı değiştirilemez</small>
                    </div>
                    
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= clean($user['email']) ?>" required>
                    </div>
                    
                    <hr>
                    <h6>Şifre Değiştir (Opsiyonel)</h6>
                    
                    <div class="mb-3">
                        <label>Mevcut Şifre</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Yeni Şifre</label>
                        <input type="password" name="new_password" class="form-control" minlength="6">
                        <small class="text-muted">Boş bırakırsanız şifre değişmez</small>
                    </div>
                    
                    <div class="mb-3">
                        <label>Yeni Şifre Tekrar</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="6">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Güncelle</button>
                    <a href="profile.php" class="btn btn-secondary w-100 mt-2">İptal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
