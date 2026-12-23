<?php
require 'functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], input($_POST, 'csrf'))) { http_response_code(403); exit('คำขอไม่ถูกต้อง'); }
    $r = getRepair((int)input($_POST, 'delete'));
    if ($r) {
        deleteRepair($r['id']);
        if ($r['photo']) @unlink(__DIR__ . '/uploads/' . basename($r['photo']));
    }
    header('Location: admin.php', true, 303);
    exit;
}
$q = input($_GET, 'q');
$room = input($_GET, 'room');
$rows = getRepairs($q, $room);
?>
<!doctype html><html lang="th"><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>ผู้ดูแล</title>
<link rel="stylesheet" href="style.css">
<h1>จัดการรายการแจ้งซ่อม</h1>
<a href="form.php">+ เพิ่มรายการ</a>
<form method="get">
<label>คำค้น<input type="search" name="q" value="<?= e($q) ?>"></label>
<label>ห้อง<select name="room"><option value="">ทุกห้อง</option>
<?php foreach (ROOMS as $v => $t): ?><option value="<?= e($v) ?>" <?= $room === $v ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach ?>
</select></label>
<button>ค้นหา</button>
</form>
<?php foreach ($rows as $r): ?>
<hr><p><b>#<?= e($r['id']) ?> <?= e($r['name']) ?></b> | <?= e($r['room_name']) ?> | <?= e($r['category_name']) ?> | <?= e(URGENCY[$r['urgency']]) ?><br><?= e($r['detail']) ?></p>
<a href="form.php?id=<?= e($r['id']) ?>">แก้ไข</a>
<form method="post" onsubmit="return confirm('ลบรายการนี้?')">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<button name="delete" value="<?= e($r['id']) ?>">ลบ</button>
</form>
<?php endforeach ?>
<?php if (!$rows): ?><p>ไม่พบรายการ</p><?php endif ?></html>
