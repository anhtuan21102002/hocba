<?php
if (!isset($NO_BOOTSTRAP)) $NO_BOOTSTRAP = false;
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Hệ thống xét tuyển học bạ</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/xettuyen/css/custom.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/xettuyen/index.php">Xét tuyển - Học bạ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/xettuyen/index.php">Trang chủ</a></li>
      </ul>
      <ul class="navbar-nav">
        <?php if(isset($_SESSION['user'])): $u = $_SESSION['user']; ?>
          <li class="nav-item"><span class="nav-link">Xin chào: <?=htmlspecialchars($u['fullname'])?> (<?=htmlspecialchars($u['role'])?>)</span></li>
          <li class="nav-item"><a class="nav-link" href="/xettuyen/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/xettuyen/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/xettuyen/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container my-4">
