<?php
require_once __DIR__ . '/../init.php';
require_role('teacher');
include __DIR__ . '/../partials/header.php';

$uid = $_SESSION['user']['id'];
$pid = intval($_GET['pid'] ?? 0);

// Kiểm tra teacher có quyền trên program
$chk = $pdo->prepare("SELECT COUNT(*) FROM teacher_program WHERE teacher_id=? AND program_id=?");
$chk->execute([$uid,$pid]); if($chk->fetchColumn()==0){ echo "<div class='alert alert-danger'>Bạn không được phân cho ngành này.</div>"; include __DIR__.'/../partials/footer.php'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $app_id = intval($_POST['app_id']);
    $action = $_POST['action'];
    if($action==='approve'){
        $pdo->prepare("UPDATE applications SET status='approved', reviewer_id=?, reviewed_at=GETDATE() WHERE id=?")->execute([$uid,$app_id]);
    } elseif($action==='reject'){
        $pdo->prepare("UPDATE applications SET status='rejected', reviewer_id=?, reviewed_at=GETDATE() WHERE id=?")->execute([$uid,$app_id]);
    }
}

$apps = $pdo->prepare("SELECT a.*, u.fullname as student_name, p.name as program_name FROM applications a JOIN users u ON a.student_id = u.id JOIN programs p ON a.program_id=p.id WHERE a.program_id=? ORDER BY a.created_at DESC");
$apps->execute([$pid]); $apps = $apps->fetchAll();
?>
<h4>Hồ sơ - <?=htmlspecialchars($apps[0]['program_name'] ?? '')?></h4>
<table class="table table-striped">
  <thead><tr><th>#</th><th>Họ tên</th><th>Khối</th><th>Trạng thái</th><th>Người duyệt</th><th>Hành động</th></tr></thead>
  <tbody>
    <?php foreach($apps as $a): ?>
      <tr>
        <td><?=$a['id']?></td>
        <td><?=htmlspecialchars($a['student_name'])?></td>
        <td><?=htmlspecialchars($a['block'])?></td>
        <td><?=htmlspecialchars($a['status'])?></td>
        <td><?php
            if($a['reviewer_id']){
              $r = $pdo->prepare("SELECT fullname FROM users WHERE id=?"); $r->execute([$a['reviewer_id']]); echo htmlspecialchars($r->fetchColumn());
            } else echo '-';
            ?></td>
        <td>
          <a class="btn btn-sm btn-info" href="/xettuyen/view_application.php?id=<?=$a['id']?>">Xem</a>
          <form style="display:inline" method="post">
            <input type="hidden" name="app_id" value="<?=$a['id']?>">
            <button name="action" value="approve" class="btn btn-sm btn-success">Duyệt</button>
            <button name="action" value="reject" class="btn btn-sm btn-danger">Không duyệt</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include __DIR__ . '/../partials/footer.php'; ?>
