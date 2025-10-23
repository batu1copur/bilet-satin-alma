<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('user');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)$_POST['amount'];
    
    if ($amount < 10) {
        setMessage('error', 'Minimum yükleme tutarı 10 ₺');
    } elseif ($amount > 10000) {
        setMessage('error', 'Maksimum yükleme tutarı 10.000 ₺');
    } else {
        $stmt = $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$amount, $_SESSION['user_id']]);
        $_SESSION['balance'] += $amount;
        
        setMessage('success', number_format($amount, 2) . ' ₺ bakiye yüklendi');
        redirect('user/profile.php');
    }
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Bakiye Yükle</h4>
            </div>
            <div class="card-body">
                <p class="text-center mb-4">
                    <strong>Mevcut Bakiye:</strong> 
                    <span class="text-success fs-4"><?= number_format($_SESSION['balance'], 2) ?> ₺</span>
                </p>
                
                <form method="POST">
                    <div class="mb-3">
                        <label>Yüklenecek Tutar (₺)</label>
                        <input type="number" name="amount" class="form-control" min="10" max="10000" step="0.01" required>
                        <small class="text-muted">Min: 10 ₺ | Max: 10.000 ₺</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>Hızlı Seçim:</strong><br>
                        <button type="button" class="btn btn-sm btn-outline-primary m-1" onclick="document.querySelector('[name=amount]').value=50">50 ₺</button>
                        <button type="button" class="btn btn-sm btn-outline-primary m-1" onclick="document.querySelector('[name=amount]').value=100">100 ₺</button>
                        <button type="button" class="btn btn-sm btn-outline-primary m-1" onclick="document.querySelector('[name=amount]').value=250">250 ₺</button>
                        <button type="button" class="btn btn-sm btn-outline-primary m-1" onclick="document.querySelector('[name=amount]').value=500">500 ₺</button>
                        <button type="button" class="btn btn-sm btn-outline-primary m-1" onclick="document.querySelector('[name=amount]').value=1000">1.000 ₺</button>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">Bakiye Yükle</button>
                    <a href="profile.php" class="btn btn-secondary w-100 mt-2">İptal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
