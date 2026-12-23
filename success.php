<?php
require 'functions.php';
$r = getRepair((int)($_SESSION['repair_id'] ?? 0));
if (!$r) { header('Location: form.php'); exit; }
?>
<!doctype html><html lang="th"><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>แจ้งซ่อมสำเร็จ</title>
<link rel="stylesheet" href="style.css">
<h1>แจ้งซ่อมสำเร็จ</h1>
<p>ผู้แจ้ง: <?= e($r['name']) ?> (<?= e($r['student_id']) ?>)</p>
<p>อีเมล: <?= e($r['email']) ?></p>
<p>ห้อง: <?= e(ROOMS[$r['room']]) ?> | <?= e(URGENCY[$r['urgency']]) ?></p>
<p>ประเภท: <?= e($r['category_name']) ?></p>
<p>จำนวน: <?= e($r['quantity']) ?> | วันที่: <?= e($r['date']) ?></p>
<p>รายละเอียด: <?= nl2br(e($r['detail'])) ?></p>
<?php if ($r['photo']): ?><img src="uploads/<?= e($r['photo']) ?>" alt="รูปที่แนบ"><?php endif ?>
<p><a href="form.php">แจ้งรายการใหม่</a></p></html>
