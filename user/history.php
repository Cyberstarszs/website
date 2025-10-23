<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
if (($_SESSION['role'] ?? '') !== 'user') { header("Location: ../index.php"); exit(); }

require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

if (!function_exists('esc')) { function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }

$user_id = (int)$_SESSION['user_id'];
$active  = 'history';

$allowed = ['all','success','pending','failed'];
$status_filter = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : 'all';
if (!in_array($status_filter, $allowed, true)) { $status_filter = 'all'; }

if ($status_filter === 'all') {
    $sql = "SELECT t.id, t.amount, t.status, t.created_at, p.name AS product_name, p.category 
            FROM transactions t 
            JOIN products p ON t.product_id = p.id 
            WHERE t.user_id = :uid 
            ORDER BY t.created_at DESC";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
} else {
    $sql = "SELECT t.id, t.amount, t.status, t.created_at, p.name AS product_name, p.category 
            FROM transactions t 
            JOIN products p ON t.product_id = p.id 
            WHERE t.user_id = :uid AND t.status = :status 
            ORDER BY t.created_at DESC";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
    $stmt->bindValue(':status', $status_filter, PDO::PARAM_STR);
}
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_transactions = count($transactions);
$total_spent = 0;
$success_count = 0; $pending_count = 0; $failed_count = 0;
foreach ($transactions as $t) {
    if ($t['status'] === 'success') { $total_spent += (int)$t['amount']; $success_count++; }
    elseif ($t['status'] === 'pending') { $pending_count++; }
    elseif ($t['status'] === 'failed') { $failed_count++; }
}

include '../includes/header.php';
?>
<style>
.page-wrap{min-height:100vh;background:linear-gradient(135deg,var(--black) 0%,var(--dark-gray) 100%)}
.card{background:linear-gradient(145deg,var(--medium-gray) 0%,var(--dark-gray) 100%);border:1px solid var(--light-gray);border-radius:15px;box-shadow:var(--shadow);transition:.25s}
.card:hover{transform:translateY(-3px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.card-header{background:linear-gradient(135deg,var(--dark-purple) 0%,var(--primary-purple) 100%);border-bottom:1px solid var(--light-purple);border-radius:15px 15px 0 0!important;padding:1rem 1.25rem}
.card-title{color:#fff;font-weight:600;margin:0;display:flex;align-items:center}
.table-dark{background:transparent;color:var(--text-light)}
.table-striped>tbody>tr:nth-of-type(odd){background-color:rgba(255,255,255,.04)}
.badge.bg-success{background:linear-gradient(135deg,#27ae60 0%,#2ecc71 100%)!important}
.badge.bg-warning{background:linear-gradient(135deg,#f39c12 0%,#f1c40f 100%)!important}
.badge.bg-danger{background:linear-gradient(135deg,#e74c3c 0%,#c0392b 100%)!important}
.badge.bg-primary{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%)!important}
.btn-primary{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%);border:none}
.btn-outline-primary{color:var(--light-purple);border:2px solid var(--light-purple);background:transparent}
.btn-outline-success{color:#27ae60;border:2px solid #27ae60;background:transparent}
.btn-outline-warning{color:#f39c12;border:2px solid #f39c12;background:transparent}
.btn-outline-danger{color:#e74c3c;border:2px solid #e74c3c;background:transparent}
.btn-outline-primary:hover,.btn-outline-success:hover,.btn-outline-warning:hover,.btn-outline-danger:hover{color:#fff}
.stat-mini .card{border:none}
.stat-mini .card.bg-primary{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%)!important}
.stat-mini .card.bg-warning{background:linear-gradient(135deg,#f39c12 0%,#f1c40f 100%)!important}
.stat-mini .card.bg-danger{background:linear-gradient(135deg,#e74c3c 0%,#c0392b 100%)!important}
@media(max-width:768px){.table-responsive{font-size:.9rem}}
</style>

<div class="page-wrap">
    <div class="container-fluid">
        <div class="row">
            <?php $active = 'history'; include '../includes/sidebar_user.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h2 class="m-0"><i class="fas fa-history me-2"></i>Riwayat Transaksi</h2>
                    <div class="btn-group">
                        <a href="history.php?status=all" class="btn btn-<?php echo $status_filter==='all'?'primary':'outline-primary'; ?>">Semua</a>
                        <a href="history.php?status=success" class="btn btn-<?php echo $status_filter==='success'?'success':'outline-success'; ?>">Sukses</a>
                        <a href="history.php?status=pending" class="btn btn-<?php echo $status_filter==='pending'?'warning':'outline-warning'; ?>">Pending</a>
                        <a href="history.php?status=failed" class="btn btn-<?php echo $status_filter==='failed'?'danger':'outline-danger'; ?>">Gagal</a>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>
                            Daftar Transaksi -
                            <span class="badge <?php
                                echo $status_filter==='all'?'bg-primary':($status_filter==='success'?'bg-success':($status_filter==='pending'?'bg-warning':'bg-danger'));
                            ?>"><?php echo esc(ucfirst($status_filter)); ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($total_transactions > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-dark table-striped table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Produk</th>
                                            <th>Kategori</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                            <th>Invoice</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($transactions as $t): ?>
                                            <tr>
                                                <td><?php echo date('d M Y H:i', strtotime($t['created_at'])); ?></td>
                                                <td><strong><?php echo esc($t['product_name']); ?></strong></td>
                                                <td><span class="badge bg-primary"><?php echo esc($t['category']); ?></span></td>
                                                <td>Rp <?php echo number_format((int)$t['amount'], 0, ',', '.'); ?></td>
                                                <td>
                                                    <span class="badge <?php
                                                        echo $t['status']==='success'?'bg-success':($t['status']==='pending'?'bg-warning':'bg-danger');
                                                    ?>"><?php echo esc($t['status']); ?></span>
                                                </td>
                                                <td>
                                                    <a class="btn btn-sm btn-outline-info" target="_blank" href="invoice.php?id=<?php echo (int)$t['id']; ?>">
                                                        <i class="fas fa-receipt me-1"></i>Invoice
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum ada transaksi</h5>
                                <p class="text-muted">Mulai belanja produk premium favorit Anda</p>
                                <a href="../index.php?page=products" class="btn btn-primary">
                                    <i class="fas fa-shopping-cart me-2"></i>Belanja Sekarang
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($total_transactions > 0): ?>
                <div class="row stat-mini">
                    <div class="col-md-4 mb-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h4 class="m-0"><?php echo $total_transactions; ?></h4>
                                <small>Total Transaksi</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h4 class="m-0">Rp <?php echo number_format((int)$total_spent, 0, ',', '.'); ?></h4>
                                <small>Total Belanja (Sukses)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <h6 class="m-0">
                                    Sukses: <?php echo $success_count; ?> •
                                    Pending: <?php echo $pending_count; ?> •
                                    Gagal: <?php echo $failed_count; ?>
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
