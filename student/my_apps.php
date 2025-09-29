<?php
require_once __DIR__ . '/../init.php';
require_role('student');
include __DIR__ . '/../partials/header.php';

$uid = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT a.*, p.name as program_name FROM applications a JOIN programs p ON a.program_id = p.id WHERE a.student_id=? ORDER BY a.created_at DESC");
$stmt->execute([$uid]); $apps = $stmt->fetchAll();
?>
<h4>Hồ sơ đã nộp</h4>
<table class="table">
  <thead><tr><th>#</th><th>Ngành</th><th>Khối</th><th>Trạng thái</th><th>File</th><th>Chi tiết</th></tr></thead>
  <tbody>
    <?php foreach($apps as $a): ?>
      <tr>
        <td><?=$a['id']?></td>
        <td><?=htmlspecialchars($a['program_name'])?></td>
        <td><?=htmlspecialchars($a['block'])?></td>
        <td><?=htmlspecialchars($a['status'])?></td>
        <td><?php if($a['transcript_file']): ?><a href="/xettuyen/uploads/<?=htmlspecialchars($a['transcript_file'])?>" target="_blank">Xem</a><?php endif; ?></td>
        <td><a class="btn btn-sm btn-info" href="/xettuyen/view_application.php?id=<?=$a['id']?>">Xem chi tiết</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include __DIR__ . '/../partials/footer.php'; ?>
