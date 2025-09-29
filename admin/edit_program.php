<?php
require_once __DIR__ . '/../init.php';
require_role('admin');
include __DIR__ . '/../partials/header.php';

$id = intval($_GET['id'] ?? 0);
if(!$id) { echo "<div class='alert alert-danger'>Chưa chọn chương trình</div>"; include __DIR__.'/../partials/footer.php'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name']);
    $block = trim($_POST['block']);
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $visible = isset($_POST['visible']) ? 1 : 0;
    $pdo->prepare("UPDATE programs SET name=?,block=?,start_date=?,end_date=?,visible=? WHERE id=?")
        ->execute([$name,$block,$start,$end,$visible,$id]);
    $msg = "Cập nhật thành công.";
}

$prog = $pdo->prepare("SELECT * FROM programs WHERE id=?");
$prog->execute([$id]); $p = $prog->fetch();
?>
<div class="col-md-8">
  <h4>Sửa ngành</h4>
  <?php if(!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
  <form method="post">
    <div class="mb-2"><input class="form-control" name="name" value="<?=htmlspecialchars($p['name'])?>"></div>
    <div class="mb-2"><input class="form-control" name="block" value="<?=htmlspecialchars($p['block'])?>"></div>
    <div class="row mb-2">
      <div class="col"><input class="form-control" type="date" name="start_date" value="<?=htmlspecialchars($p['start_date'])?>"></div>
      <div class="col"><input class="form-control" type="date" name="end_date" value="<?=htmlspecialchars($p['end_date'])?>"></div>
    </div>
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="visible" <?= $p['visible'] ? 'checked' : '' ?>><label class="form-check-label">Hiển thị</label></div>
    <button class="btn btn-primary">Lưu</button>
  </form>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
