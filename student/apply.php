<?php
require_once __DIR__ . '/../init.php';
require_role('student');
include __DIR__ . '/../partials/header.php';

$pid = intval($_GET['pid'] ?? 0);
$prog = $pdo->prepare("SELECT * FROM programs WHERE id=? AND visible=1"); $prog->execute([$pid]); $prog = $prog->fetch();
if(!$prog){ echo "<div class='alert alert-danger'>Ngành không tồn tại hoặc không hiển thị.</div>"; include __DIR__.'/../partials/footer.php'; exit; }

$today = date('Y-m-d');
if($today < $prog['start_date'] || $today > $prog['end_date']){ echo "<div class='alert alert-danger'>Đã đóng nộp.</div>"; include __DIR__.'/../partials/footer.php'; exit; }

// kiểm tra đã nộp chưa
$chk = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id=? AND program_id=?");
$chk->execute([$_SESSION['user']['id'],$pid]); if($chk->fetchColumn()>0){ echo "<div class='alert alert-info'>Bạn đã nộp ngành này.</div>"; include __DIR__.'/../partials/footer.php'; exit; }

// Cấu hình môn theo khối - ví dụ mẫu
$block = $prog['block'];
$block_subjects = [
  'A00' => ['Toán','Lý','Hóa'],
  'A01' => ['Toán','Lý','Tiếng Anh'],
  'C00' => ['Văn','Sử','Địa'],
  'D01' => ['Toán','Văn','Tiếng Anh']
];
$subjects = $block_subjects[$block] ?? ['Toán','Ngữ văn'];

if($_SERVER['REQUEST_METHOD']==='POST'){
    // validate điểm
    $scores = [];
    foreach($subjects as $s){
        $key = 'sub_'.md5($s);
        $val = trim($_POST[$key] ?? '');
        $scores[$s] = $val;
    }

    // file upload
    if(!isset($_FILES['transcript']) || $_FILES['transcript']['error']!==UPLOAD_ERR_OK){
        $err = "Vui lòng upload ảnh học bạ (jpg/png).";
    } else {
        $f = $_FILES['transcript'];
        $allowed = ['image/jpeg','image/png'];
        if(!in_array($f['type'],$allowed)) $err = "Chỉ cho phép jpg/png.";
        if($f['size'] > 100*1024*1024) $err = "Dung lượng phải < 100MB.";
        if(empty($err)){
            $ext = $f['type']==='image/png' ? '.png' : '.jpg';
            $fname = time() . '_' . bin2hex(random_bytes(6)) . $ext;
            $dest = __DIR__ . '/../uploads/' . $fname;
            if(!move_uploaded_file($f['tmp_name'],$dest)) $err = "Upload thất bại.";
        }
    }

    if(empty($err)){
        $json = json_encode($scores, JSON_UNESCAPED_UNICODE);
        $stmt = $pdo->prepare("INSERT INTO applications (student_id,program_id,block,data,transcript_file) VALUES (?,?,?,?,?)");
        $stmt->execute([$_SESSION['user']['id'],$pid,$block,$json,$fname]);
        $success = "Nộp hồ sơ thành công.";
    }
}

?>
<div class="col-md-8">
  <h4>Nộp hồ sơ - <?=htmlspecialchars($prog['name'])?></h4>
  <?php if(!empty($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
  <?php if(!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
  <form method="post" enctype="multipart/form-data">
    <?php foreach($subjects as $s): $key = 'sub_'.md5($s); ?>
      <div class="mb-2">
        <label><?=htmlspecialchars($s)?> <input class="form-control" name="<?=$key?>" required></label>
      </div>
    <?php endforeach; ?>
    <div class="mb-2">
      <label>Upload ảnh học bạ (jpg/png, <100MB)<input type="file" name="transcript" accept=".jpg,.jpeg,.png" class="form-control" required></label>
    </div>
    <button class="btn btn-primary">Nộp hồ sơ</button>
  </form>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
