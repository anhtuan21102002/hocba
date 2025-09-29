<?php
require_once 'init.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $fullname = trim($_POST['fullname'] ?? '');
    $role = in_array($_POST['role'] ?? 'student', ['admin','teacher','student']) ? $_POST['role'] : 'student';
    if(!$username || !$password || !$fullname){
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username,password,fullname,role) VALUES (?,?,?,?)");
        try {
            $stmt->execute([$username,$hash,$fullname,$role]);
            header('Location: login.php'); exit;
        } catch (Exception $e) {
            $error = "Lỗi: " . $e->getMessage();
        }
    }
}
include 'partials/header.php';
?>
<div class="col-md-6 mx-auto">
  <div class="card">
    <div class="card-body">
      <h5>Đăng ký tài khoản</h5>
      <?php if(!empty($error)): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
      <form method="post">
        <div class="mb-2"><label>Username<input class="form-control" name="username" required></label></div>
        <div class="mb-2"><label>Password<input type="password" class="form-control" name="password" required></label></div>
        <div class="mb-2"><label>Họ tên<input class="form-control" name="fullname" required></label></div>
        <div class="mb-2"><label>Vai trò
          <select class="form-select" name="role">
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="admin">Admin</option>
          </select>
        </label></div>
        <button class="btn btn-primary">Đăng ký</button>
      </form>
    </div>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
