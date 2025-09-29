<?php
require_once __DIR__ . '/../init.php';
require_role('admin');
include __DIR__ . '/../partials/header.php';

$progs = $pdo->query("SELECT * FROM programs ORDER BY created_at DESC")->fetchAll();
?>
<h4>Thống kê hồ sơ theo ngành</h4>
<table class="table table-bordered">
  <thead><tr><th>Ngành</th><th>Đã duyệt</th><th>Chưa duyệt</th><th>Không duyệt</th></tr></thead>
  <tbody>
    <?php foreach($progs as $p):
        $id = $p['id'];
        $ok = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE program_id=? AND status='approved'"); $ok->execute([$id]); $okc = $ok->fetchColumn();
        $pend = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE program_id=? AND status='pending'"); $pend->execute([$id]); $pendc = $pend->fetchColumn();
        $rej = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE program_id=? AND status='rejected'"); $rej->execute([$id]); $rejc = $rej->fetchColumn();
    ?>
      <tr>
        <td><?=htmlspecialchars($p['name'])?></td>
        <td><?=$okc?></td>
        <td><?=$pendc?></td>
        <td><?=$rejc?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include __DIR__ . '/../partials/footer.php'; ?>
