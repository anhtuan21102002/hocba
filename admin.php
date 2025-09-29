<?php
require_once 'init.php';
include 'partials/header.php';

$user = current_user();
$role = $user['role'] ?? null;

if($role === 'admin'){
    $stmt = $pdo->query("SELECT * FROM programs ORDER BY created_at DESC");
}else{
    $stmt = $pdo->prepare("SELECT * FROM programs WHERE visible = 1 ORDER BY created_at DESC");
    $stmt->execute();
}
$programs = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Danh sách ngành xét tuyển</h3>
  <?php if($role==='admin'): ?>
    <a href="admin/create_program.php" class="btn btn-primary">Tạo ngành mới</a>
  <?php endif; ?>
</div>

<div class="row">
  <?php foreach($programs as $p): ?>
    <div class="col-md-6">
      <div class="card mb-3">
        <div class="card-body">
          <h5><?=htmlspecialchars($p['name'])?> <small class="text-muted">(<?=htmlspecialchars($p['block'])?>)</small></h5>
          <p>Thời gian: <?=htmlspecialchars($p['start_date'])?> → <?=htmlspecialchars($p['end_date'])?></p>
          <div>
            <?php if($role==='student'): 
                $today = date('Y-m-d');
                if($today >= $p['start_date'] && $today <= $p['end_date']){
                    // kiểm tra đã nộp chưa
                    $chk = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ? AND program_id = ?");
                    $chk->execute([$user['id'], $p['id']]);
                    $count = $chk->fetchColumn();
                    if($count==0) echo '<a class="btn btn-sm btn-success" href="student/apply.php?pid='.$p['id'].'">Nộp hồ sơ</a>';
                    else echo '<span class="badge bg-secondary">Đã nộp</span>';
                } else {
                    echo '<span class="badge bg-danger">Đóng</span>';
                }
            elseif($role==='admin'): ?>
                <a class="btn btn-sm btn-primary" href="admin/edit_program.php?id=<?=$p['id']?>">Sửa</a>
                <a class="btn btn-sm btn-info" href="admin/assign_teacher.php?id=<?=$p['id']?>">Phân GV</a>
            <?php elseif($role==='teacher'): ?>
                <a class="btn btn-sm btn-outline-primary" href="teacher/index.php">Trang GV</a>
            <?php else: ?>
                <a class="btn btn-sm btn-outline-secondary" href="login.php">Đăng nhập</a>
            <?php endif; ?>
            <a class="btn btn-sm btn-light" href="view_application.php?prog=<?=$p['id']?>">Xem hồ sơ</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include 'partials/footer.php'; ?>
