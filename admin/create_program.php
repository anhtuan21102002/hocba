<?php
require_once __DIR__ . '/../init.php';
require_role('admin');
include __DIR__ . '/../partials/header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name']);
    $block = trim($_POST['block']);
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $visible = isset($_POST['visible']) ? 1 : 0;
    $stmt = $pdo->prepare("INSERT INTO programs (name,block,start_date,end_date,visible) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$block,$start,$end,$visible]);
    $msg = "Đã tạo ngành.";
}
?>
<div class="col-md-8">
  <h4>Tạo ngành xét tuyển</h4>
  <?php if(!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
  <form method="post">
    <div class="mb-2"><label>Tên ngành<input class="form-control" name="name" required></label></div>
    <div class="mb-2"><label>Khối<input class="form-control" name="block" placeholder="A00" required></label></div>
    <div class="row mb-2">
      <div class="col"><label>Start<input class="form-control" type="date" name="start_date" required></label></div>
      <div class="col"><label>End<input class="form-control" type="date" name="end_date" required></label></div>
    </div>
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="visible" checked><label class="form-check-label">Hiển thị</label></div>
    <button class="btn btn-primary">Tạo</button>
  </form>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
