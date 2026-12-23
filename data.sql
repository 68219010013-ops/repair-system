USE repair_db;
SET NAMES utf8mb4;
INSERT INTO users (student_id,name,email) VALUES
('68000000001','สมชาย ใจดี','a@example.com'),('68000000002','สมหญิง รักเรียน','b@example.com'),
('68000000003','อนันต์ มั่นคง','c@example.com'),('68000000004','มานี มีนา','d@example.com'),('68000000005','ปิติ ชูใจ','e@example.com');
INSERT INTO rooms (code,name) VALUES
('com1','ห้องคอมพิวเตอร์ 1'),('com2','ห้องคอมพิวเตอร์ 2'),('lib','ห้องสมุด'),('office','ห้องพักครู'),('meet','ห้องประชุม');
INSERT INTO categories (name) VALUES ('คอมพิวเตอร์'),('อุปกรณ์ต่อพ่วง'),('ไฟฟ้า'),('เครือข่าย'),('เฟอร์นิเจอร์');
INSERT INTO repairs (user_id,room_id,category_id,urgency,quantity,found_date,detail) VALUES
(1,1,1,'normal',1,'2026-12-01','จอคอมพิวเตอร์ไม่ติดตั้งแต่เช้า'),
(2,2,2,'normal',2,'2026-12-03','เมาส์คลิกไม่ติดสองตัว'),
(3,3,3,'normal',1,'2026-12-05','พัดลมมีเสียงดังผิดปกติ'),
(4,4,4,'normal',1,'2026-12-08','อินเทอร์เน็ตในห้องใช้งานไม่ได้'),
(5,5,5,'normal',3,'2026-12-10','เก้าอี้ขาหักจำนวนสามตัว');
