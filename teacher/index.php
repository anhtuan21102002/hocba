<?php
require_once __DIR__ . '/../init.php';
require_role('teacher');
include __DIR__ . '/../partials/header.php';

$uid = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT p.* FROM programs p INNER JOIN teacher_program tp ON p.id=tp.program_id WHERE tp.teacher_id=? AND p.visible=1");
$stmt->execute([$uid]); $progs = $stmt->fetchAll();
?>
<h4>Ngành được phân</h4>
<?php foreach($progs as $p): ?>
  <div class="card mb-2"><div class="card-body">
    <h5><?=htmlspecialchars($p['name'])?> (<?=htmlspecialchars($p['block'])?>)</h5>
    <a class="btn btn-sm btn-outline-primary" href="review.php?pid=<?=$p['id']?>">Xem hồ sơ</a>
  </div></div>
<?php endforeach; ?>
<?php include __DIR__ . '/../partials/footer.php'; ?>
