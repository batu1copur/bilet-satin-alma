<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    if ($username == '' || $email == '' || $password == '') {
        $_SESSION['error'] = 'Tüm alanları doldurun';
    } elseif ($password != $confirm) {
        $_SESSION['error'] = 'Şifreler eşleşmiyor';
    } elseif (strlen($password) < 6) {
        $_SESSION['error'] = 'Şifre en az 6 karakter olmalı';
    } else {
        $username = htmlspecialchars($username);
        $email = htmlspecialchars($email);
        $check_sql = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
        $check_result = $db->query($check_sql);
        $existing_user = $check_result->fetch();
        
        if ($existing_user) {
            $_SESSION['error'] = 'Bu kullanıcı adı veya email zaten kullanılıyor';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password, role, balance) VALUES ('$username', '$email', '$hashed', 'user', 1000)";
            $db->exec($sql);
            $_SESSION['success'] = 'Kayıt başarılı! Giriş yapabilirsiniz.';
            header('Location: ' . BASE_URL . 'login.php');
            exit;
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Kayıt Ol</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Kullanıcı Adı</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Şifre</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Şifre Tekrar</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Kayıt Ol</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="login.php">Zaten hesabınız var mı? Giriş yapın</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
