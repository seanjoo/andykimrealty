-- Default admin account
-- Username: admin
-- Password: AK!r3alty#2026$Sec (bcrypt hashed)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$h/eNBvGzvuHKJ1go50uX3ONiHrFm.MMOOL/ewd7TkMG8pPu1y9od6')
ON DUPLICATE KEY UPDATE password = '$2y$10$h/eNBvGzvuHKJ1go50uX3ONiHrFm.MMOOL/ewd7TkMG8pPu1y9od6';
