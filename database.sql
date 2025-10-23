-- Buat database
CREATE DATABASE IF NOT EXISTS jashub_premium;
USE jashub_premium;

-- Tabel users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    saldo DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    stock INT DEFAULT 0,
    image VARCHAR(255),
    download_link TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel transactions
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    status ENUM('pending','success','failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Tabel payments
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    proof_image VARCHAR(255),
    status ENUM('pending','confirmed','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tabel settings
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(100) DEFAULT 'Jashub Premium Store',
    contact_email VARCHAR(100),
    bank_info TEXT,
    banner_text TEXT,
    footer_text TEXT
);

-- Data default
INSERT INTO settings (site_name, contact_email, bank_info, banner_text, footer_text) 
VALUES ('Jashub Premium Store', 'admin@jashubpremium.com', 'Bank BCA: 1234567890\nBank BRI: 0987654321\nBank Mandiri: 1122334455', 'Tempat Terbaik Beli Aplikasi Premium dengan Harga Terjangkau', '© 2024 Jashub Premium Store. All rights reserved.');

-- Password: password
INSERT INTO users (username, email, password, role, saldo) 
VALUES ('admin', 'admin@jashubpremium.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1000000);

INSERT INTO products (name, price, description, category, stock, image) VALUES
('ChatGPT Plus', 250000, 'Akses penuh ChatGPT Plus dengan fitur terbaru dan kemampuan AI canggih untuk produktivitas maksimal', 'AI Tools', 100, 'chatgpt.jpg'),
('Canva Pro', 180000, 'Canva Pro lifetime dengan semua template premium, elemen grafis, dan fitur kolaborasi tim', 'Design', 150, 'canva.jpg'),
('Netflix Premium', 120000, 'Akun Netflix Premium 1 tahun garansi dengan kualitas 4K dan akses semua konten', 'Entertainment', 200, 'netflix.jpg'),
('Spotify Premium', 90000, 'Akun Spotify Premium family 6 bulan tanpa iklan, download offline, dan kualitas high', 'Music', 180, 'spotify.jpg'),
('Adobe Photoshop', 350000, 'Lisensi Adobe Photoshop full version dengan semua plugin dan update terbaru', 'Design', 80, 'photoshop.jpg'),
('Microsoft Office', 280000, 'Microsoft Office 365 1 tahun untuk 5 device dengan 1TB cloud storage', 'Productivity', 120, 'office.jpg'),
('YouTube Premium', 150000, 'YouTube Premium 1 tahun tanpa iklan, background play, dan YouTube Music', 'Entertainment', 160, 'youtube.jpg'),
('Grammarly Premium', 200000, 'Grammarly Premium 1 tahun untuk pengecekan grammar dan plagiarism advanced', 'Productivity', 90, 'grammarly.jpg');