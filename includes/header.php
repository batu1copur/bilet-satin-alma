<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>"><?= SITE_NAME ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>">Ana Sayfa</a></li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>admin/">Admin Panel</a></li>
                    <?php elseif (isFirmaAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>firma/">Firma Panel</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>user/my-tickets.php">Biletlerim</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>user/profile.php">Hesabım (<?= number_format($_SESSION['balance'], 2) ?> ₺)</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>logout.php">Çıkış (<?= clean($_SESSION['username']) ?>)</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>login.php">Giriş Yap</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>register.php">Kayıt Ol</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <?php if ($error = getMessage('error')): ?>
        <div class="alert alert-danger"><?= clean($error) ?></div>
    <?php endif; ?>
    <?php if ($success = getMessage('success')): ?>
        <div class="alert alert-success"><?= clean($success) ?></div>
    <?php endif; ?>
