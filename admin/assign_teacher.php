<?php
require_once __DIR__ . '/../init.php';
require_role('admin');
include __DIR__ . '/../xettuyen/partials/header.php';

$program_id = intval($_GET['id'] ?? 0);
if(!$program_id) { echo "Chưa chọn chương trình"; include __DIR__.'/../partials/footer.php'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $teacher_id = intval($_POST['teacher_id']);
    // xóa trước
    $pdo->prepare("DELETE FROM teacher_program WHERE program_id = ?")->execute([$program_id]);
    if($teacher_id){
        $pdo->prepare("INSERT INTO teacher_program (teacher_id,program_id) VALUES (?,?)")->execute([$teacher_id,$program_id]);
        $msg = "Đã phân giáo viên.";
    }
}

$teachers = $pdo->query("SELECT id,fullname FROM users WHERE role='teacher'")->fetchAll();
$assigned = $pdo->prepare("SELECT teacher_id FROM teacher_program WHERE program_id = ?");
$assigned->execute([$program_id]); $ass = $assigned->fetchColumn();
$prog = $pdo->prepare("SELECT * FROM programs WHERE id=?"); $prog->execute([$program_id]); $prog = $prog->fetch();
?>
<h4>Phân giáo viên cho: <?=htmlspecialchars($prog['name'])?></h4>
<?php if(!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
<form method="post">
  <div class="mb-2">
    <select class="form-select" name="teacher_id">
      <option value="0">-- Không phân --</option>
      <?php foreach($teachers as $t): ?>
        <option value="<?=$t['id']?>" <?=($t['id']==$ass)?'selected':''?>><?=htmlspecialchars($t['fullname'])?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-primary">Gán</button>
</form>
<?php include __DIR__ . '/../partials/footer.php'; ?>
