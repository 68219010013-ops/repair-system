<?php
require 'functions.php';
$q = input($_GET, 'q');
$room = input($_GET, 'room');
if (!array_key_exists($room, ROOMS)) $room = '';
$found = getRepairs($q, $room);
?>
<!doctype html><html lang="th"><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>ค้นหารายการซ่อม</title>
<link rel="stylesheet" href="style.css">
<a href="form.php">แจ้งซ่อม</a>
<h1>ค้นหารายการซ่อม</h1>
<form method="get">
<label>คำค้น<input type="search" name="q" value="<?= e($q) ?>"></label>
<label>ห้อง<select name="room"><option value="">ทุกห้อง</option>
<?php foreach (ROOMS as $v => $t): ?><option value="<?= e($v) ?>" <?= $room === $v ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach ?>
</select></label>
<button>ค้นหา</button>
</form>
<ul><?php foreach ($found as $i): ?><li><?= e($i['detail']) ?> (<?= e($i['room_name']) ?>)</li><?php endforeach ?></ul>
<?php if (!$found): ?><p>ไม่พบรายการ ลองเปลี่ยนคำค้นหรือห้อง</p><?php endif ?></html>
