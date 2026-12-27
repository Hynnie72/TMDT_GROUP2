-- Du lieu mau. Mat khau cua ca 3 tai khoan: PawHome@123
-- admin@pawhome.test, staff@pawhome.test, khach@pawhome.test
SET NAMES utf8mb4;

INSERT IGNORE INTO delivery_wards (id, name) VALUES
(1, 'Phường Sài Gòn'), (2, 'Phường Tân Định'), (3, 'Phường Bến Thành'),
(4, 'Phường Bàn Cờ'), (5, 'Phường Xuân Hòa');

INSERT IGNORE INTO users (id, full_name, email, phone, password_hash, role, email_verified_at, terms_accepted_at) VALUES
(1, 'Quản trị viên', 'admin@pawhome.test', '0900000001', '$2y$10$kOnJMMXm5zfLPmYiEcJqle0veX8Vn62UYGGGoo8K8ra9hmTEkunkK', 'admin', NOW(), NOW()),
(2, 'Nhân viên', 'staff@pawhome.test', '0900000002', '$2y$10$kOnJMMXm5zfLPmYiEcJqle0veX8Vn62UYGGGoo8K8ra9hmTEkunkK', 'staff', NOW(), NOW()),
(3, 'Khách mẫu', 'khach@pawhome.test', '0900000003', '$2y$10$kOnJMMXm5zfLPmYiEcJqle0veX8Vn62UYGGGoo8K8ra9hmTEkunkK', 'customer', NOW(), NOW());

INSERT IGNORE INTO addresses (id, user_id, receiver_name, phone, ward_id, street_address, is_default) VALUES
(1, 3, 'Khách mẫu', '0900000003', 1, '12 Đường Mẫu', 1);

INSERT IGNORE INTO pets (id, user_id, name, species, birth_date, weight_kg) VALUES
(1, 3, 'Miu', 'cat', '2024-05-01', 4.20),
(2, 3, 'Bông', 'dog', '2023-02-15', 8.50);
