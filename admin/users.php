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

$action = isset($_GET['action']) ? trim($_GET['action']) : '';
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($action === 'delete' && $user_id > 0){
    $get_csrf = $_GET['csrf'] ?? '';
    if(hash_equals($csrf_token, $get_csrf)){
        $stmt = $db->prepare("DELETE FROM users WHERE id=:id AND role='user'");
        $stmt->bindValue(':id',$user_id,PDO::PARAM_INT);
        if($stmt->execute() && $stmt->rowCount()>0){
            $success = "User berhasil dihapus!";
        }else{
            $error = "User tidak ditemukan atau tidak bisa dihapus.";
        }
    }else{
        $error = "Token tidak valid.";
    }
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_saldo'])){
    $post_csrf = $_POST['csrf'] ?? '';
    if(hash_equals($csrf_token, $post_csrf)){
        $uid = (int)($_POST['user_id'] ?? 0);
        $saldo = (int)($_POST['saldo'] ?? 0);
        if($uid > 0 && $saldo >= 0){
            $stmt = $db->prepare("UPDATE users SET saldo=:saldo WHERE id=:id AND role='user'");
            $stmt->bindValue(':saldo',$saldo,PDO::PARAM_INT);
            $stmt->bindValue(':id',$uid,PDO::PARAM_INT);
            if($stmt->execute() && $stmt->rowCount()>=0){
                $success = "Saldo user berhasil diupdate!";
            }else{
                $error = "Gagal mengupdate saldo.";
            }
        }else{
            $error = "Data tidak valid.";
        }
    }else{
        $error = "Token tidak valid.";
    }
}

$total_users = (int)$db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$total_saldo = (int)$db->query("SELECT IFNULL(SUM(saldo),0) FROM users WHERE role='user'")->fetchColumn();

$stmt = $db->prepare("SELECT id, username, email, saldo, created_at FROM users WHERE role='user' ORDER BY created_at DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$txStmt = $db->query("SELECT user_id, COUNT(*) AS cnt FROM transactions GROUP BY user_id");
$txCounts = [];
foreach($txStmt as $r){ $txCounts[(int)$r['user_id']] = (int)$r['cnt']; }
?>
<?php include '../includes/header.php'; ?>

<style>
:root{--black:#0f0f0f;--dark-gray:#1c1c1c;--medium-gray:#2b2b2b;--light-gray:#3d3d3d;--text-light:#cfcfcf;--text-lighter:#fff;--light-purple:#a78bfa;--primary-purple:#7c3aed;--shadow:0 2px 6px rgba(0,0,0,.4);--shadow-hover:0 8px 20px rgba(0,0,0,.6)}
body{background:var(--black);color:var(--text-light)}
.users-management{min-height:100vh}
.card{background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray));border:1px solid var(--light-gray);border-radius:14px;box-shadow:var(--shadow);transition:.3s;height:100%}
.card:hover{transform:translateY(-3px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.card-header{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));border-bottom:1px solid var(--light-purple);padding:1.1rem 1.25rem;border-radius:14px 14px 0 0}
.card-title{color:#fff;margin:0;display:flex;align-items:center;font-weight:600}
.card-body{padding:1.4rem}
.btn{border:none;border-radius:10px;font-weight:600}
.btn-outline-primary,.btn-outline-success{border:1px solid var(--light-gray);color:var(--text-light);background:var(--medium-gray)}
.btn-outline-primary:hover{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));border-color:var(--light-purple);color:#fff}
.btn-outline-success:hover{background:linear-gradient(135deg,#27ae60,#2ecc71);border-color:#27ae60;color:#fff}
.alert{border:none;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1rem;backdrop-filter:blur(6px)}
.alert-success{background:linear-gradient(135deg,rgba(39,174,96,.2),rgba(46,204,113,.1));border:1px solid rgba(39,174,96,.3);color:#2ecc71}
.alert-danger{background:linear-gradient(135deg,rgba(231,76,60,.2),rgba(192,57,43,.1));border:1px solid rgba(231,76,60,.3);color:#e74c3c}
.table-responsive{border-radius:0 0 12px 12px;overflow:hidden}
.table-dark{background:transparent;color:var(--text-light);margin:0}
.table-dark tbody tr:nth-child(odd){background-color:rgba(255,255,255,.03)}
.table-hover tbody tr:hover{background-color:rgba(124,58,237,.12);transition:.2s}
.table th{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));border:none;color:#fff;text-transform:uppercase;font-size:.8rem;letter-spacing:.5px}
.input-group-sm{box-shadow:var(--shadow);border-radius:8px;overflow:hidden}
.input-group-text{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));border:1px solid var(--light-purple);color:#fff;font-weight:600}
.form-control{background:var(--medium-gray);border:1px solid var(--light-gray);color:var(--text-light);border-radius:0;transition:.2s}
.form-control:focus{background:var(--medium-gray);border-color:var(--light-purple);color:var(--text-light);box-shadow:0 0 0 .2rem rgba(124,58,237,.25)}
.btn-sm{border-radius:0}
.btn-success{background:linear-gradient(135deg,#27ae60,#2ecc71)}
.btn-danger{background:linear-gradient(135deg,#e74c3c,#c0392b)}
.badge{font-size:.75rem;padding:.5em .75em;border-radius:8px;font-weight:600;letter-spacing:.3px}
.bg-info{background:linear-gradient(135deg,#3498db,#2980b9)!important}
.bg-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple))!important}
.text-primary{color:var(--light-purple)!important}
.text-success{color:#27ae60!important}
.border.rounded{border:1px solid var(--light-gray)!important;background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray))}
.border.rounded:hover{border-color:var(--light-purple)!important;transform:translateY(-2px)}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.card,.alert{animation:fadeIn .5s ease-out}
@media(max-width:768px){
    .btn-toolbar .btn-group{flex-wrap:wrap;gap:.5rem}
    .table-responsive{font-size:.9rem}
    .input-group{flex-direction:column}
    .input-group .btn{width:100%}
    .card-body{padding:1.25rem}
}
@media(max-width:576px){
    .d-flex.justify-content-between{flex-direction:column;gap:1rem}
    .table th,.table td{padding:.75rem .5rem}
    .btn-group-sm .btn{padding:.375rem .5rem}
    .row .col-6{margin-bottom:1rem}
}
</style>

<div class="users-management">
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><i class="fas fa-users me-2"></i>Kelola User</h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="btn btn-sm btn-outline-primary"><i class="fas fa-users me-1"></i>Total User: <?php echo $total_users; ?></span>
                            <span class="btn btn-sm btn-outline-success"><i class="fas fa-wallet me-1"></i>Total Saldo: Rp <?php echo number_format($total_saldo,0,',','.'); ?></span>
                        </div>
                    </div>
                </div>

                <?php if(isset($success)): ?><div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo esc($success); ?></div><?php endif; ?>
                <?php if(isset($error)): ?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo esc($error); ?></div><?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Daftar User Terdaftar <span class="badge bg-primary ms-2"><?php echo $total_users; ?> User</span></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Saldo</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Aktivitas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($users): ?>
                                        <?php foreach($users as $u): ?>
                                            <?php $tx = $txCounts[(int)$u['id']] ?? 0; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="user-avatar bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;"><i class="fas fa-user text-white"></i></div>
                                                        <div>
                                                            <strong><?php echo esc($u['username']); ?></strong><br>
                                                            <small class="text-muted">ID: <?php echo (int)$u['id']; ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo esc($u['email']); ?></td>
                                                <td>
                                                    <form method="POST" class="saldo-form d-inline">
                                                        <input type="hidden" name="csrf" value="<?php echo $csrf_token; ?>">
                                                        <input type="hidden" name="user_id" value="<?php echo (int)$u['id']; ?>">
                                                        <div class="input-group input-group-sm" style="max-width:220px;">
                                                            <span class="input-group-text">Rp</span>
                                                            <input type="number" class="form-control" name="saldo" value="<?php echo (int)$u['saldo']; ?>" min="0" step="1" data-bs-toggle="tooltip" title="Edit saldo user">
                                                            <button type="submit" name="update_saldo" class="btn btn-success btn-sm" data-bs-toggle="tooltip" title="Simpan"><i class="fas fa-save"></i></button>
                                                        </div>
                                                    </form>
                                                </td>
                                                <td>
                                                    <div class="fw-bold"><?php echo date('d M Y', strtotime($u['created_at'])); ?></div>
                                                    <small class="text-muted"><?php echo date('H:i', strtotime($u['created_at'])); ?></small>
                                                </td>
                                                <td><span class="badge bg-info" data-bs-toggle="tooltip" title="Total transaksi user"><i class="fas fa-shopping-cart me-1"></i><?php echo $tx; ?> transaksi</span></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="user_detail.php?id=<?php echo (int)$u['id']; ?>" class="btn btn-info" data-bs-toggle="tooltip" title="Lihat Detail"><i class="fas fa-eye"></i></a>
                                                        <a href="users.php?action=delete&id=<?php echo (int)$u['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-danger btn-del" data-name="<?php echo esc($u['username']); ?>" data-bs-toggle="tooltip" title="Hapus"><i class="fas fa-trash"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                <div class="text-muted">Belum ada user terdaftar</div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header"><h5 class="card-title mb-0"><i class="fas fa-chart-pie me-2"></i>Statistik User</h5></div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6 mb-3">
                                        <div class="border rounded p-3 stats-card"><h4 class="text-primary"><?php echo $total_users; ?></h4><small class="text-muted">Total User</small></div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="border rounded p-3 stats-card"><h4 class="text-success">Rp <?php echo number_format($total_saldo,0,',','.'); ?></h4><small class="text-muted">Total Saldo</small></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="border rounded p-3 stats-card"><h4 class="text-info"><?php echo number_format($total_users>0?($total_saldo/$total_users):0,0,',','.'); ?></h4><small class="text-muted">Rata-rata Saldo</small></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="border rounded p-3 stats-card"><h4 class="text-warning"><?php echo date('M Y'); ?></h4><small class="text-muted">Periode</small></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header"><h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Panduan Kelola User</h5></div>
                            <div class="card-body">
                                <div class="alert alert-success">
                                    <i class="fas fa-lightbulb me-2"></i>Gunakan form saldo inline untuk update cepat dan pantau aktivitas dari total transaksi.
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
    var tooltipTriggerList=[].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(el){return new bootstrap.Tooltip(el);});
    document.querySelectorAll('tbody tr').forEach(function(row,i){ row.style.animation='fadeIn .4s ease-out'; row.style.animationDelay=(i*0.06)+'s'; });

    document.querySelectorAll('.saldo-form').forEach(function(form){
        form.addEventListener('submit',function(e){
            var input=this.querySelector('input[name="saldo"]');
            var v=parseInt(input.value||'0',10);
            if(v<0){ e.preventDefault(); alert('Saldo tidak boleh negatif'); input.focus(); return false; }
            var btn=this.querySelector('button[type="submit"]');
            var html=btn.innerHTML;
            btn.innerHTML='<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled=true;
            setTimeout(function(){ btn.innerHTML=html; btn.disabled=false; },900);
        });
    });

    document.querySelectorAll('.btn-del').forEach(function(btn){
        btn.addEventListener('click',function(e){
            var name=this.getAttribute('data-name')||'user';
            if(!confirm('Yakin ingin menghapus '+name+'? Tindakan ini tidak dapat dibatalkan!')) e.preventDefault();
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>
