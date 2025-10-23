<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

$company_id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT * FROM companies WHERE id = ?");
$stmt->execute([$company_id]);
$company = $stmt->fetch();

if (!$company) {
    setMessage('error', 'Firma bulunamadı');
    redirect('admin/companies.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name']);
    
    $stmt = $db->prepare("UPDATE companies SET name = ? WHERE id = ?");
    $stmt->execute([$name, $company_id]);
    
    setMessage('success', 'Firma güncellendi');
    redirect('admin/companies.php');
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Firma Düzenle</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Firma Adı</label>
                        <input type="text" name="name" class="form-control" value="<?= clean($company['name']) ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Güncelle</button>
                    <a href="companies.php" class="btn btn-secondary w-100 mt-2">İptal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
