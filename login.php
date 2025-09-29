<?php
require_once 'init.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if($username && $password){
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if($user && password_verify($password, $user['password'])){
            unset($user['password']);
            $_SESSION['user'] = $user;
            header('Location: index.php'); exit;
        } else $error = "Sai username hoặc password.";
    } else $error = "Nhập đầy đủ thông tin.";
}
include 'partials/header.php';
?>
<div class="col-md-6 mx-auto">
  <div class="card">
    <div class="card-body">
      <h5>Đăng nhập</h5>
      <?php if(!empty($error)): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
      <form method="post">
        <div class="mb-2"><input class="form-control" name="username" placeholder="Username"></div>
        <div class="mb-2"><input type="password" class="form-control" name="password" placeholder="Password"></div>
        <button class="btn btn-success">Login</button>
      </form>
    </div>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
