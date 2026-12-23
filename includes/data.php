<?php
require_once __DIR__ . '/db.php';
const SELECT_REPAIR = 'SELECT r.id, u.name, u.student_id, u.email, ro.code AS room, ro.name AS room_name,
  c.id AS category, c.name AS category_name, r.urgency, r.quantity, r.found_date AS date, r.detail, r.photo
  FROM repairs r JOIN users u ON u.id = r.user_id JOIN rooms ro ON ro.id = r.room_id
  JOIN categories c ON c.id = r.category_id';

function getRooms(): array { return query('SELECT code, name FROM rooms ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR); }
function getCategories(): array { return query('SELECT id, name FROM categories ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR); }

function getRepairs(string $q = '', string $room = ''): array {
    $sql = SELECT_REPAIR . ' WHERE (r.detail LIKE ? OR u.name LIKE ?)';
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $p = [$like, $like];
    if ($room !== '') { $sql .= ' AND ro.code = ?'; $p[] = $room; }
    return query($sql . ' ORDER BY r.id DESC', $p)->fetchAll();
}
function getRepair(int $id): ?array { return query(SELECT_REPAIR . ' WHERE r.id = ?', [$id])->fetch() ?: null; }

// เพิ่ม (id = 0) หรือแก้ไข คืนค่า id
function saveRepair(array $d, int $id = 0): int {
    db()->beginTransaction();
    query('INSERT INTO users (student_id,name,email) VALUES (?,?,?)
        ON DUPLICATE KEY UPDATE name = VALUES(name), email = VALUES(email)', [$d['student_id'], $d['name'], $d['email']]);
    $user = query('SELECT id FROM users WHERE student_id = ?', [$d['student_id']])->fetchColumn();
    $room = query('SELECT id FROM rooms WHERE code = ?', [$d['room']])->fetchColumn();
    $p = [$user, $room, $d['category'], $d['urgency'], $d['quantity'], $d['date'], $d['detail'], $d['photo']];
    if ($id) {
        $p[] = $id;
        query('UPDATE repairs SET user_id=?, room_id=?, category_id=?, urgency=?, quantity=?, found_date=?, detail=?, photo=? WHERE id=?', $p);
    } else {
        query('INSERT INTO repairs (user_id,room_id,category_id,urgency,quantity,found_date,detail,photo) VALUES (?,?,?,?,?,?,?,?)', $p);
        $id = (int)db()->lastInsertId();
    }
    db()->commit();
    return $id;
}
function deleteRepair(int $id): void { query('DELETE FROM repairs WHERE id = ?', [$id]); }
