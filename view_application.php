<?php
require_once 'init.php';
include 'partials/header.php';

$id = intval($_GET['id'] ?? 0);
$prog = intval($_GET['prog'] ?? 0);
if($id){
    $stmt = $pdo->prepare("SELECT a.*, u.fullname as student_name, p.name as program_name FROM applications a JOIN users u ON a.student_id=u.id JOIN programs p ON a.program_id=p.id WHERE a.id=?");
    $stmt->execute([$id]); $a = $stmt->fetch();
} elseif($prog){
    // liệt kê hồ sơ theo program (dùng khi truy cập từ index)
    $stmt = $pdo->prepare("SELECT a.*, u.fullname as student_name FROM applications a JOIN users u ON a.student_id=u.id WHERE a.program_id=?");
    $stmt->execute([$prog]); $list = $stmt->fetchAll();
}

if(isset($a)):
?>
<div class="card">
  <div class="card-body">
    <h5>Hồ sơ #<?=$a['id']?> - <?=htmlspecialchars($a['program_name'])?></h5>
    <p><strong>Họ tên:</strong> <?=htmlspecialchars($a['student_name'])?></p>
    <p><strong>Khối:</strong> <?=htmlspecialchars($a['block'])?></p>
    <p><strong>Điểm:</strong></p>
    <?php $scores = json_decode($a['data'], true); if(is_array($scores)): ?>
      <ul>
        <?php foreach($scores as $k=>$v): ?><li><?=htmlspecialchars($k)?>: <?=htmlspecialchars($v)?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <?php if($a['transcript_file']): ?>
      <p><strong>File:</strong> <a href="/xettuyen/uploads/<?=htmlspecialchars($a['transcript_file'])?>" target="_blank">Xem ảnh học bạ</a></p>
    <?php endif; ?>
    <p><strong>Trạng thái:</strong> <?=htmlspecialchars($a['status'])?></p>
  </div>
</div>
<?php elseif(isset($list)): ?>
  <h4>Hồ sơ theo ngành</h4>
  <table class="table"><thead><tr><th>#</th><th>Họ tên</th><th>Trạng thái</th><th>Xem</th></tr></thead>
  <tbody>
    <?php foreach($list as $l): ?>
      <tr>
        <td><?=$l['id']?></td>
        <td><?=htmlspecialchars($l['student_name'])?></td>
        <td><?=htmlspecialchars($l['status'])?></td>
        <td><a class="btn btn-sm btn-info" href="/xettuyen/view_application.php?id=<?=$l['id']?>">Xem</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody></table>
<?php else: ?>
  <div class="alert alert-warning">Không tìm thấy hồ sơ.</div>
<?php endif; ?>

<?php include 'partials/footer.php'; ?>
