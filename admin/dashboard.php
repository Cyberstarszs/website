<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

$query = "SELECT COUNT(*) as total_users FROM users WHERE role='user'";
$stmt = $db->prepare($query);
$stmt->execute();
$total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'];

$query = "SELECT COUNT(*) as total_products FROM products WHERE status='active'";
$stmt = $db->prepare($query);
$stmt->execute();
$total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total_products'];

$query = "SELECT COUNT(*) as total_transactions FROM transactions WHERE status='success'";
$stmt = $db->prepare($query);
$stmt->execute();
$total_transactions = $stmt->fetch(PDO::FETCH_ASSOC)['total_transactions'];

$query = "SELECT COUNT(*) as pending_payments FROM payments WHERE status='pending'";
$stmt = $db->prepare($query);
$stmt->execute();
$pending_payments = $stmt->fetch(PDO::FETCH_ASSOC)['pending_payments'];

$query = "SELECT SUM(amount) as total_revenue FROM transactions WHERE status='success'";
$stmt = $db->prepare($query);
$stmt->execute();
$total_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0;

$query = "SELECT SUM(amount) as today_revenue FROM transactions WHERE status='success' AND DATE(created_at) = CURDATE()";
$stmt = $db->prepare($query);
$stmt->execute();
$today_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['today_revenue'] ?? 0;
?>

<?php include '../includes/header.php'; ?>

<style>
.admin-dashboard {
    background: linear-gradient(135deg, var(--black) 0%, var(--dark-gray) 100%);
    min-height: 100vh;
}

.container-fluid {
    padding: 0;
}

.sidebar {
    background: linear-gradient(145deg, var(--medium-gray) 0%, var(--dark-gray) 100%);
    border-right: 1px solid var(--light-gray);
    min-height: calc(100vh - 76px);
    padding: 0;
    box-shadow: var(--shadow);
}

.position-sticky {
    padding: 1.5rem 0;
}

.sidebar-heading {
    color: var(--text-light) !important;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid var(--light-gray);
    padding-bottom: 0.5rem;
}

.nav.flex-column {
    padding: 0 1rem;
}

.nav-link {
    color: var(--text-light) !important;
    padding: 0.75rem 1rem !important;
    margin: 0.25rem 0;
    border-radius: 8px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    font-weight: 500;
}

.nav-link:hover {
    background: linear-gradient(135deg, var(--light-purple) 0%, var(--primary-purple) 100%);
    color: var(--white) !important;
    transform: translateX(5px);
}

.nav-link.active {
    background: linear-gradient(135deg, var(--light-purple) 0%, var(--primary-purple) 100%);
    color: var(--white) !important;
    box-shadow: var(--shadow);
}

.nav-link i {
    width: 20px;
    margin-right: 0.5rem;
    font-size: 0.9rem;
}

main {
    background: transparent;
    padding: 2rem 0;
}

.border-bottom {
    border-color: var(--light-gray) !important;
}

.d-flex h2 {
    color: var(--text-lighter);
    font-weight: 700;
}

.d-flex h2 i {
    background: linear-gradient(135deg, var(--light-purple) 0%, var(--primary-purple) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.btn-outline-secondary {
    border-color: var(--light-gray);
    color: var(--text-light);
    background: var(--medium-gray);
}

.btn-outline-secondary:hover {
    background: var(--light-purple);
    border-color: var(--light-purple);
    color: var(--white);
}

.stat-card {
    background: linear-gradient(145deg, var(--medium-gray) 0%, var(--dark-gray) 100%);
    border: 1px solid var(--light-gray);
    border-radius: 15px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    box-shadow: var(--shadow);
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
    border-color: var(--light-purple);
}

.stat-card.bg-primary { background: linear-gradient(135deg, var(--light-purple) 0%, var(--primary-purple) 100%) !important; }
.stat-card.bg-success { background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%) !important; }
.stat-card.bg-warning { background: linear-gradient(135deg, #f39c12 0%, #f1c40f 100%) !important; }
.stat-card.bg-info { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%) !important; }
.stat-card.bg-dark { background: linear-gradient(135deg, var(--dark-gray) 0%, var(--black) 100%) !important; border-color: var(--light-purple); }
.stat-card.bg-secondary { background: linear-gradient(135deg, #7f8c8d 0%, #95a5a6 100%) !important; }

.stat-card h6 {
    font-size: 0.875rem;
    opacity: 0.9;
    margin-bottom: 0.5rem;
}

.stat-card h2 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
}

.stat-card .fa-2x {
    opacity: 0.8;
}

.card {
    background: linear-gradient(145deg, var(--medium-gray) 0%, var(--dark-gray) 100%);
    border: 1px solid var(--light-gray);
    border-radius: 15px;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
    height: 100%;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
    border-color: var(--light-purple);
}

.card-header {
    background: linear-gradient(135deg, var(--dark-purple) 0%, var(--primary-purple) 100%);
    border-bottom: 1px solid var(--light-purple);
    padding: 1.25rem 1.5rem;
}

.card-title {
    color: var(--white);
    font-weight: 600;
    margin: 0;
}

.card-title i {
    margin-right: 0.5rem;
}

.card-body {
    padding: 1.5rem;
}

.table-dark {
    background: transparent;
    color: var(--text-light);
    border-color: var(--light-gray);
}

.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: rgba(255, 255, 255, 0.05);
}

.table th {
    border-color: var(--light-gray);
    color: var(--text-lighter);
    font-weight: 600;
    padding: 1rem 0.75rem;
}

.table td {
    border-color: var(--light-gray);
    padding: 1rem 0.75rem;
    vertical-align: middle;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
    border-radius: 6px;
    font-weight: 600;
}

.bg-success { background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%) !important; }
.bg-warning { background: linear-gradient(135deg, #f39c12 0%, #f1c40f 100%) !important; }
.bg-danger { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%) !important; }

.btn-sm {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.btn-success {
    background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
    border: none;
}

.btn-danger {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    border: none;
}

.btn-success:hover, .btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

@media (max-width: 768px) {
    .sidebar {
        min-height: auto;
        margin-bottom: 1rem;
    }
    
    main {
        padding: 1rem 0;
    }
    
    .px-md-4 {
        padding: 0 1rem !important;
    }
    
    .stat-card {
        padding: 1.25rem;
    }
    
    .stat-card h2 {
        font-size: 1.75rem;
    }
    
    .card-body {
        padding: 1.25rem;
    }
}

@media (max-width: 576px) {
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn-toolbar {
        justify-content: flex-start;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.stat-card, .card {
    animation: fadeInUp 0.6s ease-out;
}

.stat-card:nth-child(2) { animation-delay: 0.1s; }
.stat-card:nth-child(3) { animation-delay: 0.2s; }
.stat-card:nth-child(4) { animation-delay: 0.3s; }
.stat-card:nth-child(5) { animation-delay: 0.4s; }
.stat-card:nth-child(6) { animation-delay: 0.5s; }

.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: var(--dark-gray);
}

.sidebar::-webkit-scrollbar-thumb {
    background: var(--light-purple);
    border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: var(--primary-purple);
}
</style>

<div class="admin-dashboard">
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-calendar me-1"></i><?php echo date('d M Y'); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card bg-primary text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Total User</h6>
                                    <h2 class="fw-bold"><?php echo $total_users; ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card bg-success text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Total Produk</h6>
                                    <h2 class="fw-bold"><?php echo $total_products; ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-box fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card bg-warning text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Transaksi Sukses</h6>
                                    <h2 class="fw-bold"><?php echo $total_transactions; ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-shopping-cart fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card bg-info text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Pending Payment</h6>
                                    <h2 class="fw-bold"><?php echo $pending_payments; ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-money-bill-wave fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-xl-6 col-md-6 mb-4">
                        <div class="stat-card bg-dark text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Total Pendapatan</h6>
                                    <h2 class="fw-bold">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-chart-line fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-6 col-md-6 mb-4">
                        <div class="stat-card bg-secondary text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Pendapatan Hari Ini</h6>
                                    <h2 class="fw-bold">Rp <?php echo number_format($today_revenue, 0, ',', '.'); ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calendar-day fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-exchange-alt me-2"></i>Transaksi Terbaru
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-dark table-striped">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Produk</th>
                                                <th>Jumlah</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT t.*, u.username, p.name 
                                                     FROM transactions t 
                                                     JOIN users u ON t.user_id = u.id 
                                                     JOIN products p ON t.product_id = p.id 
                                                     ORDER BY t.created_at DESC LIMIT 5";
                                            $stmt = $db->prepare($query);
                                            $stmt->execute();
                                            
                                            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                $status_class = $row['status'] == 'success' ? 'bg-success' : 
                                                               ($row['status'] == 'pending' ? 'bg-warning' : 'bg-danger');
                                                echo '<tr>
                                                        <td>'.$row['username'].'</td>
                                                        <td>'.$row['name'].'</td>
                                                        <td>Rp '.number_format($row['amount'], 0, ',', '.').'</td>
                                                        <td><span class="badge '.$status_class.'">'.$row['status'].'</span></td>
                                                      </tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center mt-2">
                                    <a href="transactions.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-money-bill-wave me-2"></i>Pembayaran Pending
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-dark table-striped">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Jumlah</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT p.*, u.username 
                                                     FROM payments p 
                                                     JOIN users u ON p.user_id = u.id 
                                                     WHERE p.status='pending' 
                                                     ORDER BY p.created_at DESC LIMIT 5";
                                            $stmt = $db->prepare($query);
                                            $stmt->execute();
                                            
                                            if($stmt->rowCount() > 0) {
                                                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                    echo '<tr>
                                                            <td>'.$row['username'].'</td>
                                                            <td>Rp '.number_format($row['amount'], 0, ',', '.').'</td>
                                                            <td>'.date('d M', strtotime($row['created_at'])).'</td>
                                                            <td>
                                                                <a href="payments.php?confirm='.$row['id'].'" class="btn btn-sm btn-success" title="Konfirmasi">
                                                                    <i class="fas fa-check"></i>
                                                                </a>
                                                                <a href="payments.php?reject='.$row['id'].'" class="btn btn-sm btn-danger" title="Tolak">
                                                                    <i class="fas fa-times"></i>
                                                                </a>
                                                            </td>
                                                          </tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="4" class="text-center">Tidak ada pembayaran pending</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center mt-2">
                                    <a href="payments.php" class="btn btn-sm btn-primary">Kelola Pembayaran</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>