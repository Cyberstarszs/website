<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

$transaction_id = isset($_GET['id']) ? $_GET['id'] : '';

if(empty($transaction_id)) {
    header("Location: history.php");
    exit();
}

$query = "SELECT t.*, u.username, u.email, p.name as product_name, p.description, p.category 
          FROM transactions t 
          JOIN users u ON t.user_id = u.id 
          JOIN products p ON t.product_id = p.id 
          WHERE t.id=:id AND t.user_id=:user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $transaction_id);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$transaction = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$transaction) {
    header("Location: history.php");
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                        <h2 class="text-success">Pembelian Berhasil!</h2>
                        <p class="text-muted">Terima kasih telah berbelanja di Jashub Premium Store</p>
                    </div>
                    
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-8">
                            <div class="card bg-dark border-success">
                                <div class="card-body">
                                    <h5 class="card-title">Detail Transaksi</h5>
                                    <div class="text-start">
                                        <p><strong>ID Transaksi:</strong> #<?php echo str_pad($transaction['id'], 6, '0', STR_PAD_LEFT); ?></p>
                                        <p><strong>Produk:</strong> <?php echo $transaction['product_name']; ?></p>
                                        <p><strong>Kategori:</strong> <span class="badge bg-primary"><?php echo $transaction['category']; ?></span></p>
                                        <p><strong>Jumlah:</strong> Rp <?php echo number_format($transaction['amount'], 0, ',', '.'); ?></p>
                                        <p><strong>Tanggal:</strong> <?php echo date('d M Y H:i', strtotime($transaction['created_at'])); ?></p>
                                        <p><strong>Status:</strong> <span class="badge bg-success"><?php echo $transaction['status']; ?></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mb-4">
                        <h6><i class="fas fa-info-circle me-2"></i>Informasi Pengiriman:</h6>
                        <p class="mb-0">
                            Produk akan dikirim ke email <strong><?php echo $transaction['email']; ?></strong> dalam waktu 1-5 menit. 
                            Jika belum menerima dalam waktu 15 menit, silakan hubungi admin.
                        </p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                        <a href="invoice.php?id=<?php echo $transaction['id']; ?>" class="btn btn-primary me-md-2" target="_blank">
                            <i class="fas fa-receipt me-2"></i>Lihat Invoice
                        </a>
                        <a href="history.php" class="btn btn-outline-primary me-md-2">
                            <i class="fas fa-history me-2"></i>Riwayat Transaksi
                        </a>
                        <a href="../index.php?page=products" class="btn btn-success">
                            <i class="fas fa-shopping-cart me-2"></i>Lanjutkan Belanja
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-question-circle me-2"></i>Butuh Bantuan?
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                            <h6>Email Support</h6>
                            <small class="text-muted">admin@jashubpremium.com</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="fab fa-whatsapp fa-2x text-success mb-2"></i>
                            <h6>WhatsApp</h6>
                            <small class="text-muted">+62 812-3456-7890</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                            <h6>Jam Operasional</h6>
                            <small class="text-muted">24/7 Support</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>