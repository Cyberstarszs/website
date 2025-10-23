<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!function_exists('esc')) { function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }
$role=$_SESSION['role']??null;
$username=isset($_SESSION['username'])?esc($_SESSION['username']):'Guest';
$is_admin=($role==='admin');
$is_user=($role==='user');
$logged_in=isset($_SESSION['user_id']);
$path=$_SERVER['PHP_SELF']??'';
$in_admin=strpos($path,'/admin/')!==false;
$in_user=strpos($path,'/user/')!==false;
$to_root=($in_admin||$in_user)?'../':'';
$to_admin=$in_admin?'':($in_user?'../admin/':'admin/');
$to_user=$in_user?'':($in_admin?'../user/':'user/');
$to_auth=($in_admin||$in_user)?'../':'';
$brand_admin_url=$to_admin.'dashboard.php';
$brand_user_url=$to_user.'dashboard.php';
$brand_public_url=$to_root.'index.php';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Jashub Premium Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{--primary:#6a2de6;--primary-2:#8a47ff;--bg:#0f0f11;--panel:#1a1a1d;--text:#f5f5f5;--muted:#bdbdbd;--ring:0 0 0 .2rem rgba(106,45,230,.35);--shadow:0 6px 30px rgba(106,45,230,.25);}
body{background:radial-gradient(1100px 700px at 10% -10%,rgba(106,45,230,.12),transparent 60%),linear-gradient(135deg,#0b0b0c,var(--bg));color:var(--text);font-family:'Poppins',sans-serif;display:flex;flex-direction:column;min-height:100vh;}
.navbar{backdrop-filter:saturate(180%) blur(12px);background:linear-gradient(135deg,rgba(26,26,29,.86),rgba(15,15,17,.86))!important;border-bottom:1px solid rgba(255,255,255,.06);}
.brand-gradient{font-weight:700;background:linear-gradient(135deg,var(--primary-2),var(--primary));-webkit-background-clip:text;-webkit-text-fill-color:transparent;font-size:clamp(1.05rem,1.2rem + .3vw,1.35rem);}
.navbar-toggler{border:1px solid rgba(255,255,255,.15);padding:.35rem .6rem;border-radius:.7rem;}
.nav-link{color:var(--text)!important;font-weight:600;border-radius:.7rem;padding:.55rem .8rem!important;}
.nav-link:hover{background:rgba(106,45,230,.16);}
.btn-primary{background:linear-gradient(135deg,var(--primary-2),var(--primary));border:0;font-weight:700;border-radius:.9rem;box-shadow:var(--shadow);}
.dropdown-menu{background:linear-gradient(135deg,#232327,#1b1b1f);border:1px solid rgba(255,255,255,.06);border-radius:1rem;padding:.4rem;}
.dropdown-item{color:var(--text);border-radius:.7rem;padding:.6rem .75rem;}
.dropdown-item:hover{background:linear-gradient(135deg,var(--primary),var(--primary-2));color:#fff;}
.avatar{width:36px;height:36px;border-radius:50%;object-fit:cover;margin-right:.5rem;border:1px solid rgba(255,255,255,.18);}
.username{max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.admin-sidebar{width:250px;background:linear-gradient(145deg,#151518,#0c0c0e);color:var(--text);position:fixed;top:0;bottom:0;left:0;padding-top:70px;border-right:1px solid rgba(255,255,255,.08);}
.admin-sidebar .nav-link{display:block;padding:.75rem 1rem;color:var(--text)!important;border-radius:.5rem;margin:.25rem .5rem;}
.admin-sidebar .nav-link:hover{background:rgba(106,45,230,.15);}
.main-content{margin-left:250px;flex:1;}
@media(max-width:991.98px){.admin-sidebar{display:none!important;}.main-content{margin-left:0!important;}.sidebar-toggle-btn{display:inline-flex!important;}}
@media(min-width:992px){.sidebar-toggle-btn{display:none!important;}}
.footer{background:linear-gradient(145deg,#151518,#0c0c0e);border-top:1px solid rgba(255,255,255,.08);color:var(--text);font-size:.95rem;box-shadow:0 -8px 32px rgba(106,45,230,.15);}
.brand-gradient{-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.footer a{transition:all .25s ease;}
.footer a:hover{color:var(--primary-2)!important;text-decoration:underline;}
.social-links a{transition:transform .25s ease,color .25s ease;}
.social-links a:hover{transform:translateY(-2px);color:var(--primary-2)!important;}
@media(max-width:767.98px){.footer{text-align:center}.footer .social-links{justify-content:center}}
@media (max-width: 991.98px){
  .admin-sidebar,
  .user-sidebar,
  .sidebar,
  #sidebar,
  aside[role="complementary"],
  [class*="sidebar"] {
    display: none !important;
    visibility: hidden !important;
  }
  .main-content,
  #main,
  .content,
  [class*="content"] {
    margin-left: 0 !important;
    padding-left: 0 !important;
  }
}

</style>
</head>
<body>
<?php if($is_admin): ?>
<nav class="navbar navbar-dark sticky-top">
  <div class="container-fluid justify-content-between align-items-center">
    <div class="d-flex align-items-center">
      <a class="navbar-brand brand-gradient d-flex align-items-center" href="<?php echo $brand_admin_url; ?>"><i class="fas fa-crown me-2"></i>Jashub Admin</a>
      <button class="btn btn-outline-light sidebar-toggle-btn ms-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarAdmin"><i class="fas fa-bars"></i></button>
    </div>
    <div class="dropdown">
      <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
        <img class="avatar" src="https://ui-avatars.com/api/?name=<?php echo urlencode($username); ?>&background=6a2de6&color=fff"><span class="username"><?php echo $username; ?></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="<?php echo $to_admin; ?>settings.php"><i class="fas fa-cog me-2"></i>Pengaturan</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="<?php echo $to_auth; ?>auth/logout.php"><i class="fas fa-right-from-bracket me-2"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="admin-sidebar">
  <nav class="nav flex-column mt-3">
    <a class="nav-link" href="dashboard.php"><i class="fas fa-gauge-high me-2"></i>Dashboard</a>
    <a class="nav-link" href="users.php"><i class="fas fa-users me-2"></i>Pengguna</a>
    <a class="nav-link" href="orders.php"><i class="fas fa-receipt me-2"></i>Pesanan</a>
    <a class="nav-link" href="settings.php"><i class="fas fa-cog me-2"></i>Pengaturan</a>
  </nav>
</div>
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarAdmin">
  <div class="offcanvas-header">
    <h6 class="offcanvas-title brand-gradient"><i class="fas fa-crown me-2"></i>Admin Menu</h6>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body p-0">
    <nav class="nav flex-column">
      <a class="nav-link" href="dashboard.php"><i class="fas fa-gauge-high me-2"></i>Dashboard</a>
      <a class="nav-link" href="users.php"><i class="fas fa-users me-2"></i>Pengguna</a>
      <a class="nav-link" href="orders.php"><i class="fas fa-receipt me-2"></i>Pesanan</a>
      <a class="nav-link" href="settings.php"><i class="fas fa-cog me-2"></i>Pengaturan</a>
    </nav>
  </div>
</div>
<?php elseif($is_user): ?>
<nav class="navbar navbar-dark sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand brand-gradient d-flex align-items-center" href="<?php echo $brand_user_url; ?>"><i class="fas fa-crown me-2"></i>Jashub User</a>
    <button class="navbar-toggler ms-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#navUserOffcanvas"><span class="navbar-toggler-icon"></span></button>
  </div>
</nav>
<div class="offcanvas offcanvas-end" id="navUserOffcanvas">
  <div class="offcanvas-header">
    <h6 class="offcanvas-title brand-gradient"><i class="fas fa-crown me-2"></i>Menu</h6>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="<?php echo $to_user; ?>dashboard.php"><i class="fas fa-gauge-high me-2"></i>Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="<?php echo $to_user; ?>topup.php"><i class="fas fa-wallet me-2"></i>Top Up</a></li>
      <li class="nav-item"><a class="nav-link" href="<?php echo $to_user; ?>history.php"><i class="fas fa-clock-rotate-left me-2"></i>Riwayat</a></li>
      <li class="nav-item"><a class="nav-link" href="<?php echo $to_user; ?>profile.php"><i class="fas fa-user-pen me-2"></i>Profil</a></li>
      <li class="nav-item mt-3"><a class="btn btn-primary w-100" href="<?php echo $to_root; ?>index.php?page=products"><i class="fas fa-bag-shopping me-2"></i>Beli Produk</a></li>
      <li class="nav-item mt-2"><a class="btn btn-outline-danger w-100" href="<?php echo $to_auth; ?>auth/logout.php"><i class="fas fa-right-from-bracket me-2"></i>Logout</a></li>
    </ul>
  </div>
</div>
<?php else: ?>
<nav class="navbar navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand brand-gradient d-flex align-items-center" href="<?php echo $brand_public_url; ?>"><i class="fas fa-crown me-2"></i>Jashub Premium Store</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navPublicOffcanvas"><span class="navbar-toggler-icon"></span></button>
  </div>
</nav>
<div class="offcanvas offcanvas-end" id="navPublicOffcanvas">
  <div class="offcanvas-header">
    <h6 class="offcanvas-title brand-gradient"><i class="fas fa-crown me-2"></i>Jashub</h6>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li><a class="nav-link" href="<?php echo $to_root; ?>index.php"><i class="fas fa-home me-2"></i>Home</a></li>
      <li><a class="nav-link" href="<?php echo $to_root; ?>index.php?page=products"><i class="fas fa-shopping-bag me-2"></i>Produk</a></li>
      <li><a class="nav-link" href="<?php echo $to_root; ?>index.php?page=about"><i class="fas fa-circle-info me-2"></i>Tentang Kami</a></li>
      <li class="mt-3"><a class="btn btn-outline-light w-100" href="<?php echo $to_root; ?>index.php?page=login"><i class="fas fa-right-to-bracket me-2"></i>Login</a></li>
      <li class="mt-2"><a class="btn btn-primary w-100" href="<?php echo $to_root; ?>index.php?page=register"><i class="fas fa-user-plus me-2"></i>Daftar</a></li>
    </ul>
  </div>
</div>
<?php endif; ?>

<div class="main-content flex-grow-1">
</div>

<?php if(!isset($_SESSION['role'])||$_SESSION['role']!=='admin'): ?>
<footer class="footer mt-auto py-5">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-6">
        <h5 class="fw-bold brand-gradient mb-3"><i class="fas fa-crown me-2"></i>Jashub Premium Store</h5>
        <p class="text-muted mb-3">Tempat terbaik untuk mendapatkan aplikasi premium dengan harga terjangkau dan garansi terpercaya.</p>
        <div class="d-flex flex-wrap gap-3 social-links">
          <a href="#" class="text-light fs-5"><i class="fab fa-facebook"></i></a>
          <a href="#" class="text-light fs-5"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-light fs-5"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-light fs-5"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <h5 class="fw-bold">Kontak Kami</h5>
        <ul class="list-unstyled text-muted mt-3">
          <li><i class="fas fa-envelope me-2"></i> admin@jashubpremium.com</li>
          <li><i class="fab fa-whatsapp me-2"></i> +62 812-3456-7890</li>
          <li><i class="fas fa-clock me-2"></i> Support 24/7</li>
        </ul>
      </div>
      <div class="col-lg-4 col-md-6">
        <h5 class="fw-bold">Link Cepat</h5>
        <ul class="list-unstyled mt-3">
          <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
          <li><a href="index.php?page=products" class="text-light text-decoration-none">Produk</a></li>
          <li><a href="index.php?page=about" class="text-light text-decoration-none">Tentang Kami</a></li>
          <?php if(!isset($_SESSION['user_id'])): ?>
          <li><a href="index.php?page=login" class="text-light text-decoration-none">Login</a></li>
          <li><a href="index.php?page=register" class="text-light text-decoration-none">Daftar</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
    <hr class="my-4 border-light opacity-25">
    <div class="text-center text-muted small">&copy; <?php echo date('Y'); ?> Jashub Premium Store. All rights reserved.</div>
  </div>
</footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
