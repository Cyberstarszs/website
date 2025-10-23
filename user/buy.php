<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
if (($_SESSION['role'] ?? '') !== 'user') { header("Location: ../index.php"); exit(); }

require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

if (!function_exists('esc')) { function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }

$user_id   = (int)$_SESSION['user_id'];
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
if ($product_id <= 0) { header("Location: ../index.php?page=products"); exit(); }

if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

$st = $db->prepare("SELECT id, name, description, category, price, stock, status FROM products WHERE id=:id AND status='active'");
$st->bindValue(':id', $product_id, PDO::PARAM_INT);
$st->execute();
$product = $st->fetch(PDO::FETCH_ASSOC);
if (!$product) { header("Location: ../index.php?page=products"); exit(); }

$su = $db->prepare("SELECT id, username, saldo FROM users WHERE id=:uid");
$su->bindValue(':uid', $user_id, PDO::PARAM_INT);
$su->execute();
$user = $su->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    $payment_method = $_POST['payment_method'] ?? 'saldo';
    if (!$ok) {
        $error = "Sesi tidak valid. Muat ulang halaman.";
    } elseif ($payment_method !== 'saldo') {
        $error = "Metode pembayaran tidak valid.";
    } else {
        try {
            $db->beginTransaction();

            $ux = $db->prepare("SELECT saldo FROM users WHERE id=:uid FOR UPDATE");
            $ux->bindValue(':uid', $user_id, PDO::PARAM_INT);
            $ux->execute();
            $userLocked = $ux->fetch(PDO::FETCH_ASSOC);

            $px = $db->prepare("SELECT stock, price, status FROM products WHERE id=:pid FOR UPDATE");
            $px->bindValue(':pid', $product_id, PDO::PARAM_INT);
            $px->execute();
            $prodLocked = $px->fetch(PDO::FETCH_ASSOC);

            if (!$prodLocked || $prodLocked['status'] !== 'active') {
                throw new Exception("Produk tidak tersedia.");
            }
            if ((int)$prodLocked['stock'] <= 0) {
                throw new Exception("Maaf, stok produk habis!");
            }
            $price = (int)$prodLocked['price'];
            if ((int)$userLocked['saldo'] < $price) {
                throw new Exception("Saldo tidak mencukupi! Silakan top up terlebih dahulu.");
            }

            $newSaldo = (int)$userLocked['saldo'] - $price;
            $uu = $db->prepare("UPDATE users SET saldo=:s WHERE id=:uid");
            $uu->bindValue(':s', $newSaldo, PDO::PARAM_INT);
            $uu->bindValue(':uid', $user_id, PDO::PARAM_INT);
            $uu->execute();

            $newStock = (int)$prodLocked['stock'] - 1;
            $up = $db->prepare("UPDATE products SET stock=:st WHERE id=:pid");
            $up->bindValue(':st', $newStock, PDO::PARAM_INT);
            $up->bindValue(':pid', $product_id, PDO::PARAM_INT);
            $up->execute();

            $ti = $db->prepare("INSERT INTO transactions (user_id, product_id, amount, payment_method, status) VALUES (:uid, :pid, :amt, :pm, 'success')");
            $ti->bindValue(':uid', $user_id, PDO::PARAM_INT);
            $ti->bindValue(':pid', $product_id, PDO::PARAM_INT);
            $ti->bindValue(':amt', $price, PDO::PARAM_INT);
            $ti->bindValue(':pm', $payment_method, PDO::PARAM_STR);
            $ti->execute();

            $transaction_id = $db->lastInsertId();
            $db->commit();

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header("Location: success.php?id=".$transaction_id);
            exit();
        } catch (Exception $e) {
            if ($db->inTransaction()) { $db->rollBack(); }
            $error = $e->getMessage();
        }
    }
}

include '../includes/header.php';
$active = null;
?>
<style>
:root {
    --primary-purple: #6a2de6;
    --dark-bg: #0e0e11;
    --card-bg: #17171b;
    --text-light: #f5f5f5;
    --text-muted: #cfcfcf;
    --border-color: #2b2b30;
    --success: #27ae60;
    --danger: #e74c3c;
    --shadow: 0 0 15px rgba(0,0,0,0.4);
}

body {
    background: var(--dark-bg);
    color: var(--text-light);
    font-family: 'Poppins', sans-serif;
}

.card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 15px;
    box-shadow: var(--shadow);
}

.card-header {
    background: linear-gradient(135deg, var(--primary-purple), #5b23d9);
    color: #fff;
    border-bottom: 1px solid var(--border-color);
    border-radius: 15px 15px 0 0;
}

.card-title {
    margin: 0;
    font-weight: 600;
}

.text-primary {
    color: var(--primary-purple) !important;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-purple), #5623c0);
    border: none;
    color: #fff;
    border-radius: 10px;
    font-weight: 500;
    transition: opacity 0.2s ease-in-out;
}
.btn-primary:hover { opacity: .9; }

.alert-info {
    background: rgba(106,45,230,0.15);
    border: 1px solid rgba(106,45,230,0.3);
    color: var(--text-light);
    border-radius: 10px;
}

.alert-danger {
    background: rgba(231,76,60,0.15);
    border: 1px solid rgba(231,76,60,0.3);
    color: var(--danger);
    border-radius: 10px;
}

.badge.bg-primary { background-color: var(--primary-purple) !important; }
.badge.bg-success { background-color: var(--success) !important; }
.badge.bg-danger  { background-color: var(--danger) !important; }

hr { border-color: var(--border-color); }

.form-check-input:checked {
    background-color: var(--primary-purple);
    border-color: var(--primary-purple);
}

a {
    color: var(--primary-purple);
    text-decoration: none;
}
a:hover { text-decoration: underline; }

/* Perbaikan visibilitas teks */
.text-muted,
.text-secondary,
small,
label,
strong.text-muted {
    color: var(--text-muted) !important;
}

.text-light,
h1, h2, h3, h4, h5, h6,
.card .text-light {
    color: var(--text-light) !important;
}

/* Penekanan visual untuk teks penting */
.text-danger,
.text-success {
    font-weight: 600;
}

/* Biar input dan tombol dalam dark mode tetap selaras */
input, select, textarea {
    background-color: #111;
    color: var(--text-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
}
input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: var(--primary-purple);
    box-shadow: 0 0 5px var(--primary-purple);
}
</style>


<div class="container-fluid py-3">
    <div class="row">
        <?php include '../includes/sidebar_user.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2 border-secondary">
                <h2 class="m-0 text-light"><i class="fas fa-shopping-cart me-2"></i>Konfirmasi Pembelian</h2>
                <div class="text-end">
                    <small class="text-muted">Saldo Anda</small>
                    <div class="<?php echo ((int)$user['saldo'] >= (int)$product['price']) ? 'text-success' : 'text-danger'; ?>">
                        Rp <?php echo number_format((float)$user['saldo'], 0, ',', '.'); ?>
                    </div>
                </div>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo esc($error); ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-info-circle me-2"></i>Detail Produk</h5>
                        </div>
                        <div class="card-body">
                            <div class="row gy-3">
                                <div class="col-md-3 text-center">
                                    <div class="d-flex align-items-center justify-content-center rounded" style="height:100px;width:100px;margin:0 auto;border:1px solid var(--border-color);background:#111;">
                                        <i class="fas fa-<?php 
                                            echo $product['category'] === 'AI Tools' ? 'robot' :
                                                 ($product['category'] === 'Design' ? 'paint-brush' :
                                                 ($product['category'] === 'Entertainment' ? 'film' :
                                                 ($product['category'] === 'Music' ? 'music' : 'laptop'))); 
                                        ?> fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <h4 class="text-primary mb-1"><?php echo esc($product['name']); ?></h4>
                                    <p class="text-muted mb-2"><?php echo esc($product['description']); ?></p>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <strong>Kategori:</strong>
                                            <span class="badge bg-primary ms-1"><?php echo esc($product['category']); ?></span>
                                        </div>
                                        <div class="col-6">
                                            <strong>Stok:</strong>
                                            <span class="badge bg-<?php echo ((int)$product['stock']>0?'success':'danger'); ?> ms-1"><?php echo (int)$product['stock']; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-credit-card me-2"></i>Metode Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" autocomplete="off">
                                <input type="hidden" name="csrf_token" value="<?php echo esc($_SESSION['csrf_token']); ?>">
                                <div class="mb-3">
                                    <label class="form-label">Pilih Metode:</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="saldo" value="saldo" checked>
                                        <label class="form-check-label" for="saldo">
                                            <i class="fas fa-wallet me-2 text-success"></i>Saldo (Rp <?php echo number_format((float)$user['saldo'], 0, ',', '.'); ?>)
                                        </label>
                                    </div>
                                </div>
                                <div class="alert alert-info">
                                    <h6 class="mb-1"><i class="fas fa-info-circle me-2"></i>Informasi Pembayaran</h6>
                                    <ul class="mb-0 mt-1 small">
                                        <li>Pembelian diproses menggunakan saldo Anda</li>
                                        <li>Pastikan saldo mencukupi sebelum konfirmasi</li>
                                        <li>Produk dikirim instan setelah pembayaran berhasil</li>
                                    </ul>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-2"
                                    onclick="return confirm('Konfirmasi pembelian produk <?php echo esc($product['name']); ?>?')">
                                    <i class="fas fa-check me-2"></i>Konfirmasi Pembelian
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-receipt me-2"></i>Ringkasan Pembelian</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Produk:</strong>
                                <p class="mb-1"><?php echo esc($product['name']); ?></p>
                                <small class="text-muted"><?php echo esc($product['category']); ?></small>
                            </div>
                            <div class="mb-3">
                                <strong>Harga:</strong>
                                <h4 class="text-primary">Rp <?php echo number_format((int)$product['price'], 0, ',', '.'); ?></h4>
                            </div>
                            <hr>
                            <div class="mb-2">
                                <strong>Saldo Anda:</strong>
                                <p class="mb-1 <?php echo ((int)$user['saldo'] >= (int)$product['price']) ? 'text-success' : 'text-danger'; ?>">
                                    Rp <?php echo number_format((float)$user['saldo'], 0, ',', '.'); ?>
                                </p>
                            </div>
                            <div class="mb-3">
                                <strong>Saldo Setelah Pembelian:</strong>
                                <p class="mb-1 <?php echo (((int)$user['saldo'] - (int)$product['price']) >= 0) ? 'text-success' : 'text-danger'; ?>">
                                    Rp <?php echo number_format(((int)$user['saldo'] - (int)$product['price']), 0, ',', '.'); ?>
                                </p>
                            </div>
                            <?php if ((int)$user['saldo'] < (int)$product['price']): ?>
                                <a href="topup.php" class="btn btn-warning w-100"><i class="fas fa-wallet me-2"></i>Top Up Saldo</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-shield-alt me-2"></i>Garansi</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success mb-0">
                                <h6 class="mb-1"><i class="fas fa-check-circle me-2"></i>Garansi 100%</h6>
                                <small>Kami menjamin produk original & aktif. Jika ada masalah, Anda bisa request penggantian dalam 30 hari.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
