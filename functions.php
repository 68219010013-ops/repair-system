<?php
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
require_once __DIR__ . '/includes/data.php';
define('ROOMS', getRooms());
define('CATEGORIES', getCategories());
const URGENCY = ['normal' => 'ปกติ', 'urgent' => 'ด่วน'];

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// รับเฉพาะข้อความ (กันการส่งอาร์เรย์เข้ามา)
function input(array $src, string $key): string {
    return is_string($src[$key] ?? null) ? trim($src[$key]) : '';
}
function length(string $s): int { return preg_match_all('/./us', $s); }

function validateRepair(array $d, bool $hasFile): array {
    $err = [];
    // 1) Required
    foreach (['name','student_id','email','room','category','urgency','quantity','date','detail'] as $f) {
        if ($d[$f] === '') $err[$f] = 'กรุณากรอกข้อมูลช่องนี้';
    }
    // 2) Length
    if (!isset($err['name']) && (length($d['name']) < 2 || length($d['name']) > 50))
        $err['name'] = 'ชื่อต้องยาว 2-50 ตัวอักษร';
    if (!isset($err['detail']) && (length($d['detail']) < 10 || length($d['detail']) > 300))
        $err['detail'] = 'รายละเอียดต้องยาว 10-300 ตัวอักษร';
    // 3) Format
    if (!isset($err['student_id']) && !preg_match('/^\d{11}$/D', $d['student_id']))
        $err['student_id'] = 'รหัสนักเรียนต้องเป็นตัวเลข 11 หลัก';
    if (!isset($err['email']) && !filter_var($d['email'], FILTER_VALIDATE_EMAIL))
        $err['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
    $dt = DateTime::createFromFormat('!Y-m-d', $d['date']);
    if (!isset($err['date']) && (!$dt || $dt->format('Y-m-d') !== $d['date']))
        $err['date'] = 'รูปแบบวันที่ไม่ถูกต้อง';
    // 4) Range
    if (!isset($err['quantity']) && filter_var($d['quantity'], FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 20]]) === false)
        $err['quantity'] = 'จำนวนต้องเป็นจำนวนเต็ม 1-20';
    if (!isset($err['date']) && $d['date'] > date('Y-m-d'))
        $err['date'] = 'วันที่พบปัญหาต้องไม่เกินวันนี้';
    if (!isset($err['date']) && $d['date'] < '2020-01-01')
        $err['date'] = 'วันที่ต้องไม่ก่อนปี 2020';
    // 5) Whitelist
    if (!isset($err['room']) && !array_key_exists($d['room'], ROOMS)) $err['room'] = 'ห้องไม่ถูกต้อง';
    if (!isset($err['urgency']) && !array_key_exists($d['urgency'], URGENCY)) $err['urgency'] = 'ความเร่งด่วนไม่ถูกต้อง';
    if (!isset($err['category']) && !array_key_exists($d['category'], CATEGORIES)) $err['category'] = 'ประเภทไม่ถูกต้อง';
    // กฎทางธุรกิจ: แจ้งด่วนต้องแนบรูป
    if ($d['urgency'] === 'urgent' && !$hasFile) $err['photo'] = 'งานด่วนต้องแนบรูปความเสียหาย';
    return $err;
}

// คืนค่า [นามสกุลไฟล์, ข้อความผิดพลาด]
function validateUpload(?array $f): array {
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    if (is_array($f['error'])) return [null, 'อัปโหลดได้ครั้งละ 1 ไฟล์'];
    if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE]) || $f['size'] > 2 * 1024 * 1024)
        return [null, 'ไฟล์ต้องไม่เกิน 2 MB'];
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return [null, 'อัปโหลดไม่สำเร็จ'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); // ตรวจชนิดจริงจากเนื้อไฟล์
    $allow = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    if (!isset($allow[$mime]) || !getimagesize($f['tmp_name'])) return [null, 'รับเฉพาะรูป JPG หรือ PNG'];
    return [$allow[$mime], null];
}
