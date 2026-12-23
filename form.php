<?php
require 'functions.php';
$keys = ['name','student_id','email','room','category','urgency','quantity','date','detail'];
$old = array_fill_keys($keys, '');
$err = [];
$id = (int)input($_GET, 'id'); // มี id = แก้ไข
$current = $id ? getRepair($id) : null;
if ($id && !$current) { http_response_code(404); exit('ไม่พบรายการ'); }
if ($current) foreach ($keys as $k) $old[$k] = (string)$current[$k];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], input($_POST, 'csrf'))) { http_response_code(403); exit('คำขอไม่ถูกต้อง กรุณาโหลดหน้าใหม่'); }
    foreach ($keys as $k) $old[$k] = input($_POST, $k);
    [$ext, $fileErr] = validateUpload($_FILES['photo'] ?? null);
    $err = validateRepair($old, $ext !== null || !empty($current['photo']));
    if ($fileErr) $err['photo'] = $fileErr;
    if (!$err) {
        $file = $current['photo'] ?? '';
        if ($ext) {
            $file = bin2hex(random_bytes(16)) . ".$ext"; // ตั้งชื่อใหม่ ไม่ใช้ชื่อจากผู้ใช้
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . "/uploads/$file"))
                $err['photo'] = 'บันทึกไฟล์ไม่สำเร็จ';
        }
        if (!$err) {
            $_SESSION['repair_id'] = saveRepair($old + ['photo' => $file], $id);
            header('Location: success.php', true, 303); // PRG
            exit;
        }
    }
}
function error(string $k): void { global $err; if (isset($err[$k])) echo '<small>' . e($err[$k]) . '</small>'; }
function field(string $k, string $label, string $type, string $attr = ''): void {
    global $old;
    echo "<label>$label<input type=\"$type\" name=\"$k\" value=\"" . e($old[$k]) . "\" $attr></label>";
    error($k);
}
?>
<!doctype html><html lang="th"><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>แจ้งซ่อม</title>
<link rel="stylesheet" href="style.css">
<a href="search.php">ค้นหารายการซ่อม</a> | <a href="admin.php">ผู้ดูแล</a>
<h1><?= $id ? 'แก้ไขรายการ' : 'แบบฟอร์มแจ้งซ่อม' ?></h1>
<?php if ($err): ?><p><small>ข้อมูลไม่ผ่าน กรุณาแก้ไข (ถ้ามีรูป ต้องเลือกใหม่)</small></p><?php endif ?>
<form method="post" enctype="multipart/form-data" <?= isset($_GET['novalidate']) ? 'novalidate' : '' ?>>
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<?php
field('name', 'ชื่อ-สกุล', 'text', 'required minlength="2" maxlength="50"');
field('student_id', 'รหัสนักเรียน', 'text', 'required pattern="\d{11}" inputmode="numeric"');
field('email', 'อีเมล', 'email', 'required');
?>
<label>ห้อง<select name="room" required><option value="">-- เลือกห้อง --</option>
<?php foreach (ROOMS as $v => $t): ?><option value="<?= e($v) ?>" <?= $old['room'] === $v ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach ?>
</select></label><?php error('room') ?>
<label>ประเภท<select name="category" required><option value="">-- เลือกประเภท --</option>
<?php foreach (CATEGORIES as $v => $t): ?><option value="<?= e($v) ?>" <?= $old['category'] === (string)$v ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach ?>
</select></label><?php error('category') ?>
<p>ความเร่งด่วน
<?php foreach (URGENCY as $v => $t): ?><label class="radio"><input type="radio" name="urgency" value="<?= e($v) ?>" required <?= $old['urgency'] === $v ? 'checked' : '' ?>> <?= e($t) ?></label><?php endforeach ?>
</p><?php error('urgency') ?>
<?php
field('quantity', 'จำนวนอุปกรณ์ที่เสีย', 'number', 'required min="1" max="20"');
field('date', 'วันที่พบปัญหา', 'date', 'required min="2020-01-01" max="' . date('Y-m-d') . '"');
?>
<label>รายละเอียด<textarea name="detail" rows="4" required minlength="10" maxlength="300"><?= e($old['detail']) ?></textarea></label><?php error('detail') ?>
<label>รูปภาพ (JPG/PNG ไม่เกิน 2 MB)<input type="file" name="photo" accept="image/jpeg,image/png"></label><?php error('photo') ?>
<button>ส่งใบแจ้งซ่อม</button>
</form></html>
