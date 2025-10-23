<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $username = clean($_POST['username']);
        $email = clean($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $company_id = $_POST['company_id'];
        
        try {
            $stmt = $db->prepare("INSERT INTO users (username, email, password, role, company_id) VALUES (?, ?, ?, 'firma_admin', ?)");
            $stmt->execute([$username, $email, $password, $company_id]);
            setMessage('success', 'Firma admin eklendi');
        } catch(PDOException $e) {
            setMessage('error', 'Kullanıcı adı veya email zaten kullanılıyor');
        }
    } elseif (isset($_POST['delete'])) {
        $db->prepare("DELETE FROM users WHERE id = ?")->execute([$_POST['id']]);
        setMessage('success', 'Firma admin silindi');
    }
    redirect('admin/firma-admins.php');
}

$admins = $db->query("SELECT u.*, c.name as company_name FROM users u 
                      LEFT JOIN companies c ON u.company_id = c.id 
                      WHERE u.role = 'firma_admin'")->fetchAll();
$companies = $db->query("SELECT * FROM companies")->fetchAll();

include '../includes/header.php';
?>

<h2>Firma Admin Yönetimi</h2>

<div class="card mb-4">
    <div class="card-header">
        <h5>Yeni Firma Admin Ekle</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="username" class="form-control" placeholder="Kullanıcı Adı" required>
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="col-md-2">
                <input type="password" name="password" class="form-control" placeholder="Şifre" required>
            </div>
            <div class="col-md-3">
                <select name="company_id" class="form-control" required>
                    <option value="">Firma Seçin</option>
                    <?php foreach ($companies as $company): ?>
                        <option value="<?= $company['id'] ?>"><?= clean($company['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" name="add" class="btn btn-primary w-100">Ekle</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Firma Adminler (<?= count($admins) ?>)</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kullanıcı Adı</th>
                    <th>Email</th>
                    <th>Firma</th>
                    <th>Kayıt Tarihi</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $admin): ?>
                <tr>
                    <td><?= $admin['id'] ?></td>
                    <td><?= clean($admin['username']) ?></td>
                    <td><?= clean($admin['email']) ?></td>
                    <td><?= clean($admin['company_name']) ?></td>
                    <td><?= date('d.m.Y', strtotime($admin['created_at'])) ?></td>
                    <td>
                        <a href="edit-firma-admin.php?id=<?= $admin['id'] ?>" class="btn btn-warning btn-sm">Düzenle</a>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= $admin['id'] ?>">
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
