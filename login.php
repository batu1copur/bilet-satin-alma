<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if ($username == '' || $password == '') {
        $_SESSION['error'] = 'Kullanıcı adı ve şifre gerekli';
    } else {
        $username = htmlspecialchars($username);
        $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
        $result = $db->query($sql);
        $user = $result->fetch();
        
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['balance'] = $user['balance'];
                $_SESSION['company_id'] = $user['company_id'];
                
                $_SESSION['success'] = 'Hoş geldiniz, ' . $user['username'];
                
                if ($user['role'] == 'admin') {
                    header('Location: ' . BASE_URL . 'admin/index.php');
                    exit;
                } elseif ($user['role'] == 'firma_admin') {
                    header('Location: ' . BASE_URL . 'firma/index.php');
                    exit;
                } else {
                    header('Location: ' . BASE_URL . 'index.php');
                    exit;
                }
            } else {
                $_SESSION['error'] = 'Kullanıcı adı veya şifre hatalı';
            }
        } else {
            $_SESSION['error'] = 'Kullanıcı adı veya şifre hatalı';
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Giriş Yap</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Kullanıcı Adı veya Email</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Şifre</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Giriş Yap</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="register.php">Hesabınız yok mu? Kayıt olun</a>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        <strong>Test Hesapları:</strong><br>
                        Admin: admin / admin123
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
