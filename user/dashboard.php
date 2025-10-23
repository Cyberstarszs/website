<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: ../index.php"); exit(); }
if(($_SESSION['role'] ?? '') !== 'user'){ header("Location: ../index.php"); exit(); }
require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();
if(!function_exists('esc')){ function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }
$user_id = (int)$_SESSION['user_id'];

$stmt = $db->prepare("SELECT id, username, saldo, created_at FROM users WHERE id=:uid");
$stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $db->prepare("SELECT COUNT(*) AS c FROM transactions WHERE user_id=:uid");
$stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
$stmt->execute();
$total_orders = (int)$stmt->fetch(PDO::FETCH_ASSOC)['c'];

$stmt = $db->prepare("SELECT COUNT(*) AS c FROM transactions WHERE user_id=:uid AND status='success'");
$stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
$stmt->execute();
$success_orders = (int)$stmt->fetch(PDO::FETCH_ASSOC)['c'];

$stmt = $db->prepare("SELECT COALESCE(SUM(amount),0) AS s FROM transactions WHERE user_id=:uid AND status='success'");
$stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
$stmt->execute();
$total_spent = (int)$stmt->fetch(PDO::FETCH_ASSOC)['s'];

include '../includes/header.php';
?>

<style>
.user-dashboard{background:linear-gradient(135deg,var(--black) 0%,var(--dark-gray) 100%);min-height:100vh;color:var(--text-light)}
.user-dashboard .container-fluid{padding:0}
.user-dashboard .sidebar{background:linear-gradient(145deg,var(--medium-gray) 0%,var(--dark-gray) 100%);border-right:1px solid var(--light-gray);min-height:calc(100vh - 64px);padding:0;box-shadow:var(--shadow)}
.user-dashboard .position-sticky{padding:1.25rem 0}
.user-dashboard .sidebar-heading{color:var(--text-light)!important;font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid var(--light-gray);padding-bottom:.5rem;margin:0 1rem 1rem}
.user-dashboard .nav.flex-column{padding:0 1rem}
.user-dashboard .nav-link{color:var(--text-light)!important;padding:.75rem 1rem!important;margin:.25rem 0;border-radius:10px;transition:all .25s ease;display:flex;align-items:center;font-weight:600}
.user-dashboard .nav-link:hover{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%);color:#fff!important;transform:translateX(4px)}
.user-dashboard .nav-link.active{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%);color:#fff!important;box-shadow:var(--shadow)}
.user-dashboard .nav-link i{width:22px;margin-right:.55rem;font-size:.95rem}
.user-dashboard main{background:transparent;padding:2rem 0}
.user-dashboard .border-bottom{border-color:var(--light-gray)!important}
.user-dashboard h2{color:var(--text-lighter);font-weight:800}
.user-dashboard h2 i{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent}

/* Stats grid: selalu rapi & center berapapun jumlah kartu */
.user-dashboard .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
@media (max-width:1200px){.user-dashboard .stats{grid-template-columns:repeat(3, minmax(0,1fr))}}
@media (max-width:992px){.user-dashboard .stats{grid-template-columns:repeat(2, minmax(0,1fr))}}
@media (max-width:576px){.user-dashboard .stats{grid-template-columns:1fr}}

.user-dashboard .stat-card{background:linear-gradient(145deg,var(--medium-gray) 0%,var(--dark-gray) 100%);border:1px solid var(--light-gray);border-radius:16px;padding:1.5rem;transition:all .25s ease;box-shadow:var(--shadow);height:100%;text-align:center;display:flex;flex-direction:column;justify-content:center}
.user-dashboard .stat-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.user-dashboard .stat-card i{opacity:.95}
.user-dashboard .stat-card h4{font-weight:700;margin:.35rem 0 .6rem}
.user-dashboard .stat-card h2{font-size:2rem;font-weight:900;margin:0}
.user-dashboard .stat-card .btn{margin-top:.65rem}
.user-dashboard .stat-primary{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%)!important;color:#fff}
.user-dashboard .stat-success{background:linear-gradient(135deg,#27ae60 0%,#2ecc71 100%)!important;color:#fff}
.user-dashboard .stat-info{background:linear-gradient(135deg,#3498db 0%,#2980b9 100%)!important;color:#fff}

/* Cards */
.user-dashboard .card{background:linear-gradient(145deg,var(--medium-gray) 0%,var(--dark-gray) 100%);border:1px solid var(--light-gray);border-radius:16px;box-shadow:var(--shadow);transition:all .25s ease;height:100%}
.user-dashboard .card:hover{transform:translateY(-2px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.user-dashboard .card-header{background:linear-gradient(135deg,var(--dark-purple) 0%,var(--primary-purple) 100%);border-bottom:1px solid var(--light-purple);padding:1.1rem 1.3rem;border-radius:16px 16px 0 0!important}
.user-dashboard .card-title{color:#fff;font-weight:700;margin:0;display:flex;align-items:center}
.user-dashboard .card-title i{margin-right:.55rem}
.user-dashboard .card-body{padding:1.3rem}

/* Table */
.user-dashboard .table-dark{background:transparent;color:var(--text-light);border-color:var(--light-gray)}
.user-dashboard .table-striped>tbody>tr:nth-of-type(odd){background-color:rgba(255,255,255,.05)}
.user-dashboard .table th{border-color:var(--light-gray);color:var(--text-lighter);font-weight:800;padding:1rem .75rem;text-transform:uppercase;font-size:.78rem;letter-spacing:.5px}
.user-dashboard .table td{border-color:var(--light-gray);padding:1rem .75rem;vertical-align:middle}
.user-dashboard .badge{font-size:.75rem;padding:.5em .75em;border-radius:8px;font-weight:800;letter-spacing:.3px;text-transform:uppercase}
.user-dashboard .bg-success{background:linear-gradient(135deg,#27ae60 0%,#2ecc71 100%)!important}
.user-dashboard .bg-warning{background:linear-gradient(135deg,#f39c12 0%,#f1c40f 100%)!important}
.user-dashboard .bg-danger{background:linear-gradient(135deg,#e74c3c 0%,#c0392b 100%)!important}

/* Buttons */
.user-dashboard .btn{border:none;border-radius:10px;font-weight:800;transition:all .25s ease}
.user-dashboard .btn-primary{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%);color:#fff}
.user-dashboard .btn-primary:hover{background:linear-gradient(135deg,var(--primary-purple) 0%,var(--light-purple) 100%);transform:translateY(-2px);box-shadow:var(--shadow-hover)}
.user-dashboard .btn-success{background:linear-gradient(135deg,#27ae60 0%,#2ecc71 100%);color:#fff}
.user-dashboard .btn-info{background:linear-gradient(135deg,#3498db 0%,#2980b9 100%);color:#fff}

/* Layout responsive */
@media (max-width:992px){.user-dashboard main{padding:1.25rem 0}}
@media (max-width:768px){.user-dashboard .sidebar{min-height:auto;margin-bottom:1rem}.user-dashboard .px-md-4{padding:0 1rem!important}.user-dashboard .card-body{padding:1.1rem}}
@media (max-width:576px){.user-dashboard .header-row{flex-direction:column;gap:12px}.user-dashboard .table-responsive{font-size:.9rem}}

/* Animations */
@keyframes fadeInUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
.user-dashboard .stat-card,.user-dashboard .card{animation:fadeInUp .55s ease-out}
.user-dashboard .stat-card:nth-child(2){animation-delay:.05s}
.user-dashboard .stat-card:nth-child(3){animation-delay:.1s}
</style>

<div class="user-dashboard">
  <div class="container-fluid">
    <div class="row">
      <?php include '../includes/sidebar_user.php'; ?>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom header-row">
          <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard User</h2>
          <div class="text-end">
            <h5 class="text-muted">Selamat datang, <?php echo esc($user['username']); ?>!</h5>
            <small class="text-muted">Member sejak <?php echo date('d M Y', strtotime($user['created_at'])); ?></small>
          </div>
        </div>

        <div class="stats mb-4">
          <div class="stat-card stat-primary">
            <i class="fas fa-wallet fa-2x mb-2"></i>
            <h4>Saldo Anda</h4>
            <h2 class="fw-bold">Rp <?php echo number_format((float)$user['saldo'], 0, ',', '.'); ?></h2>
            <a href="topup.php" class="btn btn-light btn-sm"><i class="fas fa-plus me-1"></i>Top Up</a>
          </div>
          <div class="stat-card stat-success">
            <i class="fas fa-shopping-cart fa-2x mb-2"></i>
            <h4>Total Pesanan</h4>
            <h2 class="fw-bold"><?php echo (int)$total_orders; ?></h2>
            <a href="history.php" class="btn btn-light btn-sm"><i class="fas fa-eye me-1"></i>Lihat</a>
          </div>
          <div class="stat-card stat-info">
            <i class="fas fa-check-circle fa-2x mb-2"></i>
            <h4>Pesanan Sukses</h4>
            <h2 class="fw-bold"><?php echo (int)$success_orders; ?></h2>
            <small>Total belanja: Rp <?php echo number_format((int)$total_spent, 0, ',', '.'); ?></small>
          </div>
        </div>

        <div class="row">
          <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card">
              <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Transaksi Terbaru</h5>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-dark table-striped table-hover">
                    <thead>
                      <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $stmt = $db->prepare("SELECT t.amount, t.status, t.created_at, p.name FROM transactions t JOIN products p ON t.product_id=p.id WHERE t.user_id=:uid ORDER BY t.created_at DESC LIMIT 5");
                        $stmt->bindValue(':uid',$user_id,PDO::PARAM_INT);
                        $stmt->execute();
                        if($stmt->rowCount()>0){
                          while($r=$stmt->fetch(PDO::FETCH_ASSOC)){
                            $cls = $r['status']==='success'?'bg-success':($r['status']==='pending'?'bg-warning':'bg-danger');
                            echo '<tr>';
                            echo '<td>'.esc($r['name']).'</td>';
                            echo '<td>Rp '.number_format((float)$r['amount'],0,',','.').'</td>';
                            echo '<td><span class="badge '.$cls.'">'.esc($r['status']).'</span></td>';
                            echo '<td>'.date('d M Y H:i',strtotime($r['created_at'])).'</td>';
                            echo '</tr>';
                          }
                        } else {
                          echo '<tr><td colspan="4" class="text-center">Belum ada transaksi</td></tr>';
                        }
                      ?>
                    </tbody>
                  </table>
                </div>
                <div class="text-center mt-3">
                  <a href="history.php" class="btn btn-primary">Lihat Semua Transaksi</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card">
              <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
              </div>
              <div class="card-body">
                <div class="d-grid gap-2">
                  <a href="../index.php?page=products" class="btn btn-primary"><i class="fas fa-shopping-cart me-2"></i>Beli Produk</a>
                  <a href="topup.php" class="btn btn-success"><i class="fas fa-wallet me-2"></i>Top Up Saldo</a>
                  <a href="profile.php" class="btn btn-info"><i class="fas fa-user-edit me-2"></i>Edit Profil</a>
                </div>
              </div>
            </div>
            <div class="card mt-4">
              <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h5>
              </div>
              <div class="card-body">
                <div class="alert" style="background:linear-gradient(135deg,rgba(52,152,219,.2) 0%,rgba(41,128,185,.1) 100%);border:1px solid rgba(52,152,219,.3);color:#3498db;border-radius:12px;">
                  <small><i class="fas fa-lightbulb me-2"></i>Pastikan saldo mencukupi sebelum melakukan pembelian. Top up saldo terlebih dahulu jika diperlukan.</small>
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
  document.querySelectorAll('tbody tr').forEach((r,i)=>{r.style.animation='fadeInUp .45s ease-out both';r.style.animationDelay=`${i*0.05}s`});
});
</script>


