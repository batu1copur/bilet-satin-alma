<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $name = clean($_POST['name']);
        $stmt = $db->prepare("INSERT INTO companies (name) VALUES (?)");
        $stmt->execute([$name]);
        setMessage('success', 'Firma eklendi');
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $db->prepare("DELETE FROM companies WHERE id = ?")->execute([$id]);
        setMessage('success', 'Firma silindi');
    }
    redirect('admin/companies.php');
}

$companies = $db->query("SELECT c.*, COUNT(t.id) as trip_count FROM companies c 
                         LEFT JOIN trips t ON c.id = t.company_id 
                         GROUP BY c.id")->fetchAll();

include '../includes/header.php';
?>

<h2>Firma Yönetimi</h2>

<div class="card mb-4">
    <div class="card-header">
        <h5>Yeni Firma Ekle</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="name" class="form-control" placeholder="Firma Adı" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add" class="btn btn-primary w-100">Ekle</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Firmalar (<?= count($companies) ?>)</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Firma Adı</th>
                    <th>Sefer Sayısı</th>
                    <th>Kayıt Tarihi</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $company): ?>
                <tr>
                    <td><?= $company['id'] ?></td>
                    <td><?= clean($company['name']) ?></td>
                    <td><?= $company['trip_count'] ?></td>
                    <td><?= date('d.m.Y', strtotime($company['created_at'])) ?></td>
                    <td>
                        <a href="edit-company.php?id=<?= $company['id'] ?>" class="btn btn-warning btn-sm">Düzenle</a>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= $company['id'] ?>">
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
