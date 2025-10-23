<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../index.php");
    exit();
}
require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$allowed_periods = ['today','week','month','year'];
$period = isset($_GET['period']) ? strtolower(trim($_GET['period'])) : 'today';
if(!in_array($period,$allowed_periods,true)){ $period = 'today'; }

$now = new DateTime('now');
$start = clone $now; $end = clone $now;
if($period==='today'){
    $start->setTime(0,0,0);
    $end->setTime(23,59,59);
}elseif($period==='week'){
    $start->modify('monday this week')->setTime(0,0,0);
    $end->modify('sunday this week')->setTime(23,59,59);
}elseif($period==='month'){
    $start->modify('first day of this month')->setTime(0,0,0);
    $end->modify('last day of this month')->setTime(23,59,59);
}elseif($period==='year'){
    $start = new DateTime(date('Y-01-01 00:00:00'));
    $end = new DateTime(date('Y-12-31 23:59:59'));
}

$startStr = $start->format('Y-m-d H:i:s');
$endStr = $end->format('Y-m-d H:i:s');

$sqlTx = "SELECT t.id, t.user_id, t.product_id, t.amount, t.status, t.payment_method, t.created_at,
                 u.username, p.name AS product_name, p.category
          FROM transactions t
          JOIN users u ON t.user_id = u.id
          JOIN products p ON t.product_id = p.id
          WHERE t.status = 'success' AND t.created_at BETWEEN :s AND :e
          ORDER BY t.created_at DESC";
$stmt = $db->prepare($sqlTx);
$stmt->bindValue(':s',$startStr);
stmt: {
    $stmt->bindValue(':e',$endStr);
    $stmt->execute();
}
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_revenue = 0;
$total_transactions = 0;
$category_stats = [];
if($transactions){
    foreach($transactions as $tr){
        $amt = (int)$tr['amount'];
        $total_revenue += $amt;
        $total_transactions++;
        $cat = (string)$tr['category'];
        if(!isset($category_stats[$cat])){ $category_stats[$cat] = 0; }
        $category_stats[$cat] += $amt;
    }
}

$stmtU = $db->prepare("SELECT COUNT(*) FROM users WHERE role='user' AND created_at BETWEEN :s AND :e");
$stmtU->bindValue(':s',$startStr);
$stmtU->bindValue(':e',$endStr);
$stmtU->execute();
$new_users = (int)$stmtU->fetchColumn();

$stmtP = $db->prepare("SELECT IFNULL(SUM(amount),0) FROM payments WHERE status='confirmed' AND created_at BETWEEN :s AND :e");
$stmtP->bindValue(':s',$startStr);
$stmtP->bindValue(':e',$endStr);
$stmtP->execute();
$total_topup = (int)$stmtP->fetchColumn();

$sqlLatest = "SELECT t.id, t.amount, t.created_at, u.username, p.name AS product_name
              FROM transactions t
              JOIN users u ON t.user_id = u.id
              JOIN products p ON t.product_id = p.id
              WHERE t.status='success' AND t.created_at BETWEEN :s AND :e
              ORDER BY t.created_at DESC
              LIMIT 5";
$stmtL = $db->prepare($sqlLatest);
$stmtL->bindValue(':s',$startStr);
$stmtL->bindValue(':e',$endStr);
$stmtL->execute();
$latest = $stmtL->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>

<style>
:root{--black:#0f0f0f;--dark-gray:#1c1c1c;--medium-gray:#2b2b2b;--light-gray:#3d3d3d;--text-light:#cfcfcf;--text-lighter:#fff;--light-purple:#a78bfa;--primary-purple:#7c3aed;--shadow:0 2px 6px rgba(0,0,0,.4);--shadow-hover:0 8px 20px rgba(0,0,0,.6)}
body{background:var(--black);color:var(--text-light)}
.reports-page{min-height:100vh}
.stat-card{background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray));border:1px solid var(--light-gray);border-radius:15px;padding:1.5rem;transition:.3s;box-shadow:var(--shadow);height:100%}
.stat-card:hover{transform:translateY(-5px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.stat-card.bg-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple))!important}
.stat-card.bg-success{background:linear-gradient(135deg,#27ae60,#2ecc71)!important}
.stat-card.bg-info{background:linear-gradient(135deg,#3498db,#2980b9)!important}
.stat-card.bg-warning{background:linear-gradient(135deg,#f39c12,#f1c40f)!important}
.stat-card h6{font-size:.875rem;margin-bottom:.5rem}
.stat-card h2{font-size:2rem;font-weight:700;margin:0}
.card{background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray));border:1px solid var(--light-gray);border-radius:15px;box-shadow:var(--shadow);transition:.3s;height:100%;margin-bottom:1.5rem}
.card:hover{transform:translateY(-3px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.card-header{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));border-bottom:1px solid var(--light-purple);padding:1.25rem 1.5rem;border-radius:15px 15px 0 0!important}
.card-title{color:#fff;font-weight:600;margin:0;display:flex;align-items:center}
.card-title i{margin-right:.5rem}
.card-body{padding:1.5rem}
.table-responsive{border-radius:0 0 12px 12px;overflow:hidden}
.table-dark{background:transparent;color:var(--text-light);margin:0}
.table-dark tbody tr:nth-child(odd){background-color:rgba(255,255,255,.03)}
.table-hover tbody tr:hover{background-color:rgba(124,58,237,.12);transform:scale(1.01);transition:.2s}
.table th{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));border:none;color:#fff;text-transform:uppercase;font-size:.875rem;letter-spacing:.5px}
.table td{border-color:var(--light-gray);padding:1rem .75rem;vertical-align:middle;color:var(--text-light)}
.progress{background:var(--medium-gray);border-radius:10px;height:20px;overflow:hidden;border:1px solid var(--light-gray)}
.progress-bar{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));border-radius:10px;font-size:.75rem;font-weight:600;display:flex;align-items:center;justify-content:center;transition:width .6s ease}
.export-card{border:2px solid transparent;border-radius:12px;transition:.3s;height:100%}
.export-card:hover{transform:translateY(-5px);box-shadow:var(--shadow-hover)}
.export-card.border-primary{border-color:var(--light-purple)!important}
.export-card.border-success{border-color:#27ae60!important}
.export-card.border-info{border-color:#3498db!important}
.btn{border:none;border-radius:10px;font-weight:600;padding:.75rem 1.5rem;transition:.3s}
.btn-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));color:#fff}
.btn-primary:hover{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));transform:translateY(-2px);box-shadow:var(--shadow-hover)}
.btn-outline-primary{color:var(--light-purple);border:2px solid var(--light-purple);background:transparent}
.btn-outline-primary:hover{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));color:#fff;border-color:transparent}
.btn-success{background:linear-gradient(135deg,#27ae60,#2ecc71);color:#fff}
.btn-success:hover{background:linear-gradient(135deg,#219653,#27ae60)}
.btn-info{background:linear-gradient(135deg,#3498db,#2980b9);color:#fff}
.btn-info:hover{background:linear-gradient(135deg,#2980b9,#21618c)}
.badge{font-size:.75rem;padding:.5em .75em;border-radius:8px;font-weight:700;letter-spacing:.3px;position:relative;overflow:hidden}
.badge::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);transition:left .5s}
.badge:hover::before{left:100%}
.amount{font-weight:700;color:#27ae60}
.text-muted{color:#a0a0a0!important}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.card,.stat-card,.export-card{animation:fadeIn .5s ease-out}
@media(max-width:768px){
    .btn-group{flex-wrap:wrap;gap:.5rem}
    .btn-group .btn{margin:.125rem;flex:1;min-width:100px}
    .table-responsive{font-size:.875rem}
    .stat-card{padding:1.25rem}
    .stat-card h2{font-size:1.75rem}
    .card-body{padding:1.25rem}
}
@media(max-width:576px){
    .d-flex.justify-content-between{flex-direction:column;gap:1rem}
    .table th,.table td{padding:.75rem .5rem}
    .row .col-md-6,.row .col-md-4{margin-bottom:1rem}
}
</style>

<div class="reports-page">
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><i class="fas fa-chart-bar me-2"></i>Laporan & Analitik</h2>
                    <div class="btn-group">
                        <a href="reports.php?period=today" class="btn btn-<?php echo $period==='today'?'primary active':'outline-primary'; ?>"><i class="fas fa-calendar-day me-1"></i>Hari Ini</a>
                        <a href="reports.php?period=week" class="btn btn-<?php echo $period==='week'?'primary active':'outline-primary'; ?>"><i class="fas fa-calendar-week me-1"></i>Minggu Ini</a>
                        <a href="reports.php?period=month" class="btn btn-<?php echo $period==='month'?'primary active':'outline-primary'; ?>"><i class="fas fa-calendar-alt me-1"></i>Bulan Ini</a>
                        <a href="reports.php?period=year" class="btn btn-<?php echo $period==='year'?'primary active':'outline-primary'; ?>"><i class="fas fa-calendar me-1"></i>Tahun Ini</a>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card bg-primary text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Total Pendapatan</h6>
                                    <h2 class="fw-bold">Rp <?php echo number_format($total_revenue,0,',','.'); ?></h2>
                                    <small>Transaksi Sukses</small>
                                </div>
                                <div class="align-self-center"><i class="fas fa-money-bill-wave fa-2x opacity-50"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card bg-success text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Total Transaksi</h6>
                                    <h2 class="fw-bold"><?php echo $total_transactions; ?></h2>
                                    <small>Transaksi Berhasil</small>
                                </div>
                                <div class="align-self-center"><i class="fas fa-shopping-cart fa-2x opacity-50"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card bg-info text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">User Baru</h6>
                                    <h2 class="fw-bold"><?php echo $new_users; ?></h2>
                                    <small>Registrasi Baru</small>
                                </div>
                                <div class="align-self-center"><i class="fas fa-user-plus fa-2x opacity-50"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card bg-warning text-white">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-normal">Total Top Up</h6>
                                    <h2 class="fw-bold">Rp <?php echo number_format($total_topup,0,',','.'); ?></h2>
                                    <small>Top Up Dikonfirmasi</small>
                                </div>
                                <div class="align-self-center"><i class="fas fa-wallet fa-2x opacity-50"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-chart-pie me-2"></i>Pendapatan per Kategori
                                    <span class="badge bg-primary ms-2"><?php echo count($category_stats); ?> Kategori</span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if(!empty($category_stats)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-dark table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Kategori</th>
                                                    <th>Pendapatan</th>
                                                    <th>Persentase</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($category_stats as $category => $revenue): ?>
                                                    <?php $percentage = $total_revenue>0 ? ($revenue/$total_revenue)*100 : 0; $pf = number_format($percentage,1); ?>
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <i class="fas fa-<?php echo $category==='AI Tools'?'robot':($category==='Design'?'paint-brush':($category==='Entertainment'?'film':($category==='Music'?'music':'laptop'))); ?> me-2 text-primary"></i>
                                                                <span><?php echo esc($category); ?></span>
                                                            </div>
                                                        </td>
                                                        <td><span class="amount">Rp <?php echo number_format($revenue,0,',','.'); ?></span></td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="progress flex-grow-1 me-2" style="height:20px;">
                                                                    <div class="progress-bar bg-primary" style="width: <?php echo $percentage; ?>%"><?php echo $pf; ?>%</div>
                                                                </div>
                                                                <small class="text-muted"><?php echo $pf; ?>%</small>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Tidak ada data transaksi untuk periode ini</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Transaksi Terbaru
                                    <span class="badge bg-success ms-2"><?php echo min(5, max(0,count($latest))); ?> Transaksi</span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-dark table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Produk</th>
                                                <th>Jumlah</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($latest): ?>
                                                <?php foreach($latest as $row): ?>
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="user-avatar bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width:32px;height:32px;">
                                                                    <i class="fas fa-user text-white" style="font-size:.8rem;"></i>
                                                                </div>
                                                                <span><?php echo esc($row['username']); ?></span>
                                                            </div>
                                                        </td>
                                                        <td><?php echo esc($row['product_name']); ?></td>
                                                        <td><span class="amount">Rp <?php echo number_format((int)$row['amount'],0,',','.'); ?></span></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="3" class="text-center py-4">
                                                        <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">Tidak ada transaksi untuk periode ini</p>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5 class="card-title mb-0"><i class="fas fa-download me-2"></i>Export Data Laporan</h5></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <div class="card export-card border-primary">
                                    <div class="card-body text-center">
                                        <i class="fas fa-file-csv fa-3x text-primary mb-3"></i>
                                        <h5>Export CSV</h5>
                                        <p class="text-muted">Data transaksi dalam format CSV yang mudah diolah</p>
                                        <a href="export.php?type=csv&period=<?php echo esc($period); ?>&s=<?php echo urlencode($startStr); ?>&e=<?php echo urlencode($endStr); ?>" class="btn btn-primary w-100"><i class="fas fa-download me-2"></i>Download CSV</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="card export-card border-success">
                                    <div class="card-body text-center">
                                        <i class="fas fa-file-excel fa-3x text-success mb-3"></i>
                                        <h5>Export Excel</h5>
                                        <p class="text-muted">Data transaksi dalam format Excel dengan formatting</p>
                                        <a href="export.php?type=excel&period=<?php echo esc($period); ?>&s=<?php echo urlencode($startStr); ?>&e=<?php echo urlencode($endStr); ?>" class="btn btn-success w-100"><i class="fas fa-download me-2"></i>Download Excel</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="card export-card border-info">
                                    <div class="card-body text-center">
                                        <i class="fas fa-file-pdf fa-3x text-info mb-3"></i>
                                        <h5>Export PDF</h5>
                                        <p class="text-muted">Laporan lengkap dalam format PDF yang rapi</p>
                                        <a href="export.php?type=pdf&period=<?php echo esc($period); ?>&s=<?php echo urlencode($startStr); ?>&e=<?php echo urlencode($endStr); ?>" class="btn btn-info w-100"><i class="fas fa-download me-2"></i>Download PDF</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
    var t=[].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    t.map(function(el){return new bootstrap.Tooltip(el);});
    document.querySelectorAll('.progress-bar').forEach(function(bar){
        var w=bar.style.width||'0%';
        bar.style.width='0%';
        setTimeout(function(){ bar.style.width=w; },100);
    });
});
</script>

