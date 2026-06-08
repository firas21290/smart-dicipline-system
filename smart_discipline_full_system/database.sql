CREATE DATABASE IF NOT EXISTS smart_discipline;
USE smart_discipline;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),
  role ENUM('admin','users')
);

INSERT INTO users (username,password,role) VALUES
('admin', MD5('admin123'), 'admin'),
('users', MD5('users123'), 'users');

CREATE TABLE pelanggaran_master (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggaran VARCHAR(100),
  poin INT
);

INSERT INTO pelanggaran_master (nama_pelanggaran,poin) VALUES
('Terlambat',10),
('Tidak pakai seragam',15),
('Membolos',25);

CREATE TABLE pelanggaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_siswa VARCHAR(100),
  pelanggaran_id INT,
  poin INT,
  status ENUM('Belum','Sudah') DEFAULT 'Belum',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pelanggaran_id) REFERENCES pelanggaran_master(id) ON DELETE SET NULL
);
