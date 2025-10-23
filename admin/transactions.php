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

$allowed_status = ['all','success','pending','failed'];
$status_filter = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : 'all';
if(!in_array($status_filter, $allowed_status, true)){ $status_filter = 'all'; }

if($status_filter === 'all'){
    $sql = "SELECT t.*, u.username, u.email, p.name AS product_name 
            FROM transactions t 
            JOIN users u ON t.user_id = u.id 
            JOIN products p ON t.product_id = p.id 
            ORDER BY t.created_at DESC";
    $stmt = $db->prepare($sql);
} else {
    $sql = "SELECT t.*, u.username, u.email, p.name AS product_name 
            FROM transactions t 
            JOIN users u ON t.user_id = u.id 
            JOIN products p ON t.product_id = p.id 
            WHERE t.status = :status 
            ORDER BY t.created_at DESC";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':status', $status_filter);
}
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_transactions = count($transactions);
$total_revenue = 0;
if($transactions){
    foreach($transactions as $t){
        if(($t['status'] ?? '') === 'success'){
            $total_revenue += (int)$t['amount'];
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<style>
:root{--black:#0f0f0f;--dark-gray:#1c1c1c;--medium-gray:#2b2b2b;--light-gray:#3d3d3d;--text-light:#cfcfcf;--text-lighter:#fff;--light-purple:#a78bfa;--primary-purple:#7c3aed;--shadow:0 2px 6px rgba(0,0,0,.4);--shadow-hover:0 8px 20px rgba(0,0,0,.6)}
body{background:var(--black);color:var(--text-light)}
.transactions-page{min-height:100vh}
.card{background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray));border:1px solid var(--light-gray);border-radius:14px;box-shadow:var(--shadow);transition:.3s;margin-bottom:1.25rem}
.card:hover{transform:translateY(-3px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.card-header{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));border-bottom:1px solid var(--light-purple);padding:1.1rem 1.25rem;border-radius:14px 14px 0 0}
.card-title{color:#fff;margin:0;display:flex;align-items:center;font-weight:600}
.card-body{padding:1.4rem}
.btn{border:none;border-radius:10px;font-weight:600}
.btn-outline-primary,.btn-outline-success{border:1px solid var(--light-gray);color:var(--text-light);background:var(--medium-gray)}
.btn-outline-primary:hover{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));border-color:var(--light-purple);color:#fff}
.btn-outline-success:hover{background:linear-gradient(135deg,#27ae60,#2ecc71);border-color:#27ae60;color:#fff}
.btn-group .btn{border-radius:8px;margin:0 .25rem;font-weight:600;transition:.3s}
.btn-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple))}
.btn-outline-primary{color:var(--light-purple);border:2px solid var(--light-purple);background:transparent}
.btn-outline-primary:hover{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));color:#fff;border-color:transparent}
.btn-success{background:linear-gradient(135deg,#27ae60,#2ecc71)}
.btn-outline-success{color:#27ae60;border:2px solid #27ae60;background:transparent}
.btn-outline-success:hover{background:linear-gradient(135deg,#27ae60,#2ecc71);color:#fff;border-color:transparent}
.btn-warning{background:linear-gradient(135deg,#f39c12,#f1c40f)}
.btn-outline-warning{color:#f39c12;border:2px solid #f39c12;background:transparent}
.btn-outline-warning:hover{background:linear-gradient(135deg,#f39c12,#f1c40f);color:#fff;border-color:transparent}
.btn-danger{background:linear-gradient(135deg,#e74c3c,#c0392b)}
.btn-outline-danger{color:#e74c3c;border:2px solid #e74c3c;background:transparent}
.btn-outline-danger:hover{background:linear-gradient(135deg,#e74c3c,#c0392b);color:#fff;border-color:transparent}
.table-responsive{border-radius:0 0 12px 12px;overflow:hidden}
.table-dark{background:transparent;color:var(--text-light);margin:0}
.table-dark tbody tr:nth-child(odd){background-color:rgba(255,255,255,.03)}
.table-hover tbody tr:hover{background-color:rgba(124,58,237,.12);transform:scale(1.005);transition:.2s}
.table th{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));border:none;color:#fff;text-transform:uppercase;font-size:.8rem;letter-spacing:.5px}
.table td{border-color:var(--light-gray);padding:1rem .75rem;vertical-align:middle;color:var(--text-light)}
.badge{font-size:.75rem;padding:.5em .75em;border-radius:8px;font-weight:700;letter-spacing:.3px;position:relative;overflow:hidden}
.badge::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);transition:left .5s}
.badge:hover::before{left:100%}
.bg-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple))!important}
.bg-success{background:linear-gradient(135deg,#27ae60,#2ecc71)!important}
.bg-warning{background:linear-gradient(135deg,#f39c12,#f1c40f)!important}
.bg-danger{background:linear-gradient(135deg,#e74c3c,#c0392b)!important}
.bg-secondary{background:linear-gradient(135deg,#6c757d,#495057)!important}
.bg-info{background:linear-gradient(135deg,#3498db,#2980b9)!important}
.stats-card{border-radius:12px;padding:1.5rem;text-align:center;transition:.3s;height:100%;border:1px solid transparent;animation:fadeIn .5s ease-out}
.stats-card:hover{transform:translateY(-5px);border-color:var(--light-purple);box-shadow:var(--shadow-hover)}
.stats-card h4{font-size:2rem;font-weight:700;margin-bottom:.5rem}
.stats-card p{margin:0;opacity:.9;font-size:.9rem}
.transaction-id{font-family:"Courier New",monospace;font-weight:600;color:var(--text-lighter)}
.amount{font-weight:700;color:#27ae60}
.text-primary{color:var(--light-purple)!important}
.text-success{color:#27ae60!important}
.text-warning{color:#f39c12!important}
.text-danger{color:#e74c3c!important}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:768px){
    .btn-group{flex-wrap:wrap;gap:.5rem}
    .btn-group .btn{margin:.125rem;flex:1;min-width:80px}
    .table-responsive{font-size:.9rem}
    .card-body{padding:1.25rem}
    .stats-card{padding:1.25rem}
    .stats-card h4{font-size:1.75rem}
}
@media(max-width:576px){
    .d-flex.justify-content-between{flex-direction:column;gap:1rem}
    .table th,.table td{padding:.75rem .5rem}
    .card-body{padding:1.1rem}
}
</style>

<div class="transactions-page">
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><i class="fas fa-exchange-alt me-2"></i>Data Transaksi</h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="btn btn-sm btn-outline-primary"><i class="fas fa-list me-1"></i>Total: <?php echo $total_transactions; ?></span>
                            <span class="btn btn-sm btn-outline-success"><i class="fas fa-chart-line me-1"></i>Revenue: Rp <?php echo number_format($total_revenue,0,',','.'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="btn-group w-100">
                            <a href="transactions.php?status=all" class="btn btn-<?php echo $status_filter==='all'?'primary active':'outline-primary'; ?>"><i class="fas fa-layer-group me-1"></i>Semua</a>
                            <a href="transactions.php?status=success" class="btn btn-<?php echo $status_filter==='success'?'success active':'outline-success'; ?>"><i class="fas fa-check-circle me-1"></i>Sukses</a>
                            <a href="transactions.php?status=pending" class="btn btn-<?php echo $status_filter==='pending'?'warning active':'outline-warning'; ?>"><i class="fas fa-clock me-1"></i>Pending</a>
                            <a href="transactions.php?status=failed" class="btn btn-<?php echo $status_filter==='failed'?'danger active':'outline-danger'; ?>"><i class="fas fa-times-circle me-1"></i>Gagal</a>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>
                            Daftar Transaksi -
                            <span class="text-<?php echo $status_filter==='all'?'primary':($status_filter==='success'?'success':($status_filter==='pending'?'warning':'danger')); ?>">
                                <?php echo ucfirst($status_filter); ?>
                                <span class="badge bg-<?php echo $status_filter==='all'?'primary':($status_filter==='success'?'success':($status_filter==='pending'?'warning':'danger')); ?> ms-2"><?php echo $total_transactions; ?></span>
                            </span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>ID Transaksi</th>
                                        <th>Tanggal & Waktu</th>
                                        <th>User</th>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($transactions): ?>
                                        <?php foreach($transactions as $t): ?>
                                            <tr>
                                                <td><span class="transaction-id">#<?php echo str_pad((int)$t['id'],6,'0',STR_PAD_LEFT); ?></span></td>
                                                <td>
                                                    <div class="fw-bold"><?php echo date('d M Y', strtotime($t['created_at'])); ?></div>
                                                    <small class="text-muted"><?php echo date('H:i', strtotime($t['created_at'])); ?></small>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="user-avatar bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width:36px;height:36px;"><i class="fas fa-user text-white"></i></div>
                                                        <div>
                                                            <strong><?php echo esc($t['username']); ?></strong><br>
                                                            <small class="text-muted"><?php echo esc($t['email']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold"><?php echo esc($t['product_name']); ?></div>
                                                    <small class="text-muted">ID: <?php echo (int)$t['product_id']; ?></small>
                                                </td>
                                                <td><span class="amount">Rp <?php echo number_format((int)$t['amount'],0,',','.'); ?></span></td>
                                                <td>
                                                    <?php $method = trim((string)($t['payment_method'] ?? '')); $method = $method === '' ? 'Saldo' : $method; ?>
                                                    <span class="badge bg-secondary" data-bs-toggle="tooltip" title="Metode Pembayaran">
                                                        <i class="fas fa-<?php echo strtolower($method)==='saldo'?'wallet':'credit-card'; ?> me-1"></i><?php echo esc($method); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php $st = $t['status']; ?>
                                                    <span class="badge bg-<?php echo $st==='success'?'success':($st==='pending'?'warning':'danger'); ?>" data-bs-toggle="tooltip" title="Status Transaksi: <?php echo esc(ucfirst($st)); ?>">
                                                        <i class="fas fa-<?php echo $st==='success'?'check':($st==='pending'?'clock':'times'); ?> me-1"></i><?php echo esc(ucfirst($st)); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                                <div class="text-muted">Tidak ada data transaksi dengan status <?php echo esc($status_filter); ?></div>
                                                <small class="text-muted">Transaksi akan muncul di sini setelah user melakukan pembelian</small>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-3 mb-4">
                        <div class="stats-card bg-primary text-white">
                            <h4><?php echo count(array_filter($transactions,function($x){ return ($x['status'] ?? '')==='success'; })); ?></h4>
                            <p><i class="fas fa-check-circle me-2"></i>Transaksi Sukses</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stats-card bg-warning text-white">
                            <h4><?php echo count(array_filter($transactions,function($x){ return ($x['status'] ?? '')==='pending'; })); ?></h4>
                            <p><i class="fas fa-clock me-2"></i>Transaksi Pending</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stats-card bg-danger text-white">
                            <h4><?php echo count(array_filter($transactions,function($x){ return ($x['status'] ?? '')==='failed'; })); ?></h4>
                            <p><i class="fas fa-times-circle me-2"></i>Transaksi Gagal</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stats-card bg-info text-white">
                            <h4>Rp <?php echo number_format($total_revenue,0,',','.'); ?></h4>
                            <p><i class="fas fa-money-bill-wave me-2"></i>Total Pendapatan</p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
    var tooltipTriggerList=[].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(el){return new bootstrap.Tooltip(el);});
    document.querySelectorAll('tbody tr').forEach(function(row,i){
        row.style.animation='fadeIn .4s ease-out';
        row.style.animationDelay=(i*0.06)+'s';
    });
    document.querySelectorAll('.btn-group .btn').forEach(function(btn){
        btn.addEventListener('click',function(){
            document.querySelectorAll('.btn-group .btn').forEach(function(b){b.classList.remove('active');});
            this.classList.add('active');
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>
