<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../index.php");
    exit();
}
require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrf_token = $_SESSION['csrf_token'];

function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$status_filter = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : 'pending';
$allowed_status = ['pending','confirmed','rejected'];
if(!in_array($status_filter,$allowed_status)){ $status_filter = 'pending'; }

if(isset($_GET['confirm'])){
    $payment_id = (int)$_GET['confirm'];
    $get_csrf = $_GET['csrf'] ?? '';
    if(hash_equals($csrf_token, $get_csrf) && $payment_id > 0){
        try{
            $db->beginTransaction();
            $stmt = $db->prepare("SELECT * FROM payments WHERE id=:id FOR UPDATE");
            $stmt->bindValue(':id',$payment_id,PDO::PARAM_INT);
            $stmt->execute();
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);
            if($payment && $payment['status']==='pending'){
                $stmt = $db->prepare("UPDATE payments SET status='confirmed' WHERE id=:id");
                $stmt->bindValue(':id',$payment_id,PDO::PARAM_INT);
                $stmt->execute();
                $stmt = $db->prepare("UPDATE users SET saldo = saldo + :amount WHERE id=:uid");
                $stmt->bindValue(':amount',(int)$payment['amount'],PDO::PARAM_INT);
                $stmt->bindValue(':uid',(int)$payment['user_id'],PDO::PARAM_INT);
                $stmt->execute();
                $db->commit();
                $success = "Pembayaran berhasil dikonfirmasi! Saldo user telah ditambahkan.";
                $status_filter = 'pending';
            } else {
                $db->rollBack();
                $error = "Pembayaran tidak ditemukan atau sudah diproses.";
            }
        } catch(Exception $e){
            if($db->inTransaction()) $db->rollBack();
            $error = "Terjadi kesalahan saat konfirmasi.";
        }
    } else {
        $error = "Token tidak valid.";
    }
}

if(isset($_GET['reject'])){
    $payment_id = (int)$_GET['reject'];
    $get_csrf = $_GET['csrf'] ?? '';
    if(hash_equals($csrf_token, $get_csrf) && $payment_id > 0){
        $stmt = $db->prepare("UPDATE payments SET status='rejected' WHERE id=:id AND status='pending'");
        $stmt->bindValue(':id',$payment_id,PDO::PARAM_INT);
        if($stmt->execute() && $stmt->rowCount() > 0){
            $success = "Pembayaran berhasil ditolak!";
            $status_filter = 'pending';
        } else {
            $error = "Pembayaran tidak ditemukan atau sudah diproses.";
        }
    } else {
        $error = "Token tidak valid.";
    }
}

$stmt = $db->prepare("SELECT p.*, u.username, u.email FROM payments p JOIN users u ON p.user_id = u.id WHERE p.status=:status ORDER BY p.created_at DESC");
$stmt->bindValue(':status',$status_filter);
$stmt->execute();
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>

<style>
:root{--black:#0f0f0f;--dark-gray:#1c1c1c;--medium-gray:#2b2b2b;--light-gray:#3d3d3d;--text-light:#cfcfcf;--text-lighter:#fff;--light-purple:#a78bfa;--primary-purple:#7c3aed;--shadow:0 2px 6px rgba(0,0,0,.4);--shadow-hover:0 8px 20px rgba(0,0,0,.6)}
body{background:var(--black);color:var(--text-light)}
.payments-page{min-height:100vh}
.card{background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray));border:1px solid var(--light-gray);border-radius:14px;box-shadow:var(--shadow);transition:.3s}
.card:hover{transform:translateY(-3px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.card-header{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));color:#fff;border-radius:14px 14px 0 0;padding:1.1rem 1.25rem}
.card-title{margin:0;display:flex;align-items:center;font-weight:600}
.btn{border:none;border-radius:10px;font-weight:600;padding:.6rem 1.1rem}
.btn-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));color:#fff}
.btn-outline-primary{color:var(--light-purple);border:2px solid var(--light-purple);background:transparent}
.btn-outline-primary:hover{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));color:#fff;border-color:transparent}
.btn-success{background:linear-gradient(135deg,#27ae60,#2ecc71);color:#fff}
.btn-outline-success{color:#27ae60;border:2px solid #27ae60;background:transparent}
.btn-outline-success:hover{background:linear-gradient(135deg,#27ae60,#2ecc71);color:#fff;border-color:transparent}
.btn-danger{background:linear-gradient(135deg,#e74c3c,#c0392b);color:#fff}
.btn-outline-danger{color:#e74c3c;border:2px solid #e74c3c;background:transparent}
.btn-outline-danger:hover{background:linear-gradient(135deg,#e74c3c,#c0392b);color:#fff;border-color:transparent}
.alert{border:none;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1rem;backdrop-filter:blur(6px)}
.alert-success{background:linear-gradient(135deg,rgba(39,174,96,.2),rgba(46,204,113,.1));border:1px solid rgba(39,174,96,.3);color:#2ecc71}
.alert-danger{background:linear-gradient(135deg,rgba(231,76,60,.2),rgba(192,57,43,.1));border:1px solid rgba(231,76,60,.3);color:#e74c3c}
.table-responsive{border-radius:0 0 12px 12px;overflow:hidden}
.table-dark{background:transparent;color:var(--text-light)}
.table-dark tbody tr:nth-child(odd){background-color:rgba(255,255,255,.03)}
.table-hover tbody tr:hover{background-color:rgba(124,58,237,.12)}
.table th{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));color:#fff;border:none;text-transform:uppercase;font-size:.8rem;letter-spacing:.5px}
.badge{font-size:.72rem;padding:.45em .6em;border-radius:8px;font-weight:700;letter-spacing:.3px;position:relative;overflow:hidden}
.badge::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);transition:left .5s}
.badge:hover::before{left:100%}
.bg-warning{background:linear-gradient(135deg,#f39c12,#f1c40f)!important}
.bg-success{background:linear-gradient(135deg,#27ae60,#2ecc71)!important}
.bg-danger{background:linear-gradient(135deg,#e74c3c,#c0392b)!important}
.btn-group-sm .btn{padding:.45rem .65rem}
@media(max-width:768px){main{padding:1rem!important}.table-responsive{font-size:.9rem}.btn-group{flex-wrap:wrap;gap:.5rem}}
</style>

<div class="payments-page">
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><i class="fas fa-money-bill-wave me-2"></i>Konfirmasi Pembayaran</h2>
                    <div class="btn-group">
                        <a href="payments.php?status=pending" class="btn btn-<?php echo $status_filter==='pending'?'primary':'outline-primary'; ?>"><i class="fas fa-clock me-1"></i>Pending</a>
                        <a href="payments.php?status=confirmed" class="btn btn-<?php echo $status_filter==='confirmed'?'success':'outline-success'; ?>"><i class="fas fa-check me-1"></i>Dikonfirmasi</a>
                        <a href="payments.php?status=rejected" class="btn btn-<?php echo $status_filter==='rejected'?'danger':'outline-danger'; ?>"><i class="fas fa-times me-1"></i>Ditolak</a>
                    </div>
                </div>

                <?php if(isset($success)): ?><div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo esc($success); ?></div><?php endif; ?>
                <?php if(isset($error)): ?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo esc($error); ?></div><?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fas fa-list me-2"></i>Daftar Pembayaran -
                            <span class="text-<?php echo $status_filter==='pending'?'warning':($status_filter==='confirmed'?'success':'danger'); ?>">
                                <?php echo ucfirst($status_filter); ?>
                                <span class="badge bg-<?php echo $status_filter==='pending'?'warning':($status_filter==='confirmed'?'success':'danger'); ?> ms-2"><?php echo count($payments); ?></span>
                            </span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Jumlah</th>
                                        <th>Bukti</th>
                                        <th>Status</th>
                                        <?php if($status_filter==='pending'): ?><th>Aksi</th><?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($payments): ?>
                                        <?php foreach($payments as $p): ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-bold"><?php echo date('d M Y', strtotime($p['created_at'])); ?></div>
                                                    <small class="text-muted"><?php echo date('H:i', strtotime($p['created_at'])); ?></small>
                                                </td>
                                                <td>
                                                    <div class="fw-bold"><?php echo esc($p['username']); ?></div>
                                                    <small class="text-muted">ID: <?php echo (int)$p['user_id']; ?></small>
                                                </td>
                                                <td><?php echo esc($p['email']); ?></td>
                                                <td><span class="fw-bold text-success">Rp <?php echo number_format((int)$p['amount'],0,',','.'); ?></span></td>
                                                <td>
                                                    <?php if(!empty($p['proof_image'])): ?>
                                                        <a href="<?php echo '../uploads/'.rawurlencode($p['proof_image']); ?>" target="_blank" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Lihat Bukti Transfer"><i class="fas fa-eye me-1"></i>Lihat</a>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Tidak Ada</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $p['status']==='confirmed'?'success':($p['status']==='pending'?'warning':'danger'); ?>">
                                                        <i class="fas fa-<?php echo $p['status']==='confirmed'?'check':($p['status']==='pending'?'clock':'times'); ?> me-1"></i><?php echo ucfirst($p['status']); ?>
                                                    </span>
                                                </td>
                                                <?php if($status_filter==='pending'): ?>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="payments.php?confirm=<?php echo (int)$p['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-success btn-confirm" data-bs-toggle="tooltip" title="Konfirmasi"><i class="fas fa-check"></i></a>
                                                            <a href="payments.php?reject=<?php echo (int)$p['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-danger btn-reject" data-bs-toggle="tooltip" title="Tolak"><i class="fas fa-times"></i></a>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="<?php echo $status_filter==='pending'?'7':'6'; ?>" class="text-center py-4">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <div class="text-muted">Tidak ada data pembayaran dengan status <?php echo esc($status_filter); ?></div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php if($status_filter==='pending'): ?>
                    <div class="alert alert-success mt-4">
                        <i class="fas fa-info-circle me-2"></i>Pastikan bukti transfer valid dan jumlah sesuai sebelum konfirmasi.
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
    var tooltipTriggerList=[].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(el){return new bootstrap.Tooltip(el);});
    document.querySelectorAll('.btn-confirm').forEach(function(b){
        b.addEventListener('click',function(e){
            if(!confirm('Konfirmasi pembayaran ini? Saldo akan ditambahkan ke user.')) e.preventDefault();
        });
    });
    document.querySelectorAll('.btn-reject').forEach(function(b){
        b.addEventListener('click',function(e){
            if(!confirm('Tolak pembayaran ini?')) e.preventDefault();
        });
    });
    document.querySelectorAll('tbody tr').forEach(function(row,i){
        row.style.animation='fadeIn .4s ease-out';
        row.style.animationDelay=(i*0.06)+'s';
    });
});
</script>

<?php include '../includes/footer.php'; ?>
