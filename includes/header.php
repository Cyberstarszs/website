<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!function_exists('esc')) {
    function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

$role      = $_SESSION['role']   ?? null;
$username  = isset($_SESSION['username']) ? esc($_SESSION['username']) : 'Guest';
$is_admin  = ($role === 'admin');
$is_user   = ($role === 'user');
$logged_in = isset($_SESSION['user_id']);

$path      = $_SERVER['PHP_SELF'] ?? '';
$in_admin  = strpos($path, '/admin/') !== false;
$in_user   = strpos($path, '/user/')  !== false;

$to_root   = ($in_admin || $in_user) ? '../' : '';
$to_admin  = $in_admin ? '' : ($in_user ? '../admin/' : 'admin/');
$to_user   = $in_user  ? '' : ($in_admin ? '../user/'  : 'user/');
$to_auth   = ($in_admin || $in_user) ? '../' : '';

$brand_admin_url = $to_admin.'dashboard.php';
$brand_user_url  = $to_user.'dashboard.php';
$brand_public_url= $to_root.'index.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jashub Premium Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --primary-purple:#6a0dad;--light-purple:#8a2be2;--dark-purple:#4b0082;
  --black:#000;--dark-gray:#1a1a1a;--medium-gray:#2d2d2d;--light-gray:#404040;
  --text-light:#e0e0e0;--text-lighter:#fff;--shadow:0 4px 15px rgba(106,13,173,.3);
  --shadow-hover:0 8px 25px rgba(106,13,173,.5)
}
body{background:linear-gradient(135deg,var(--dark-gray),#0d0d0d);color:var(--text-light);
     font-family:'Poppins',sans-serif;min-height:100vh;display:flex;flex-direction:column}
.main-content{flex:1}
.navbar{background:linear-gradient(135deg,var(--dark-gray),var(--black));
        border-bottom:2px solid var(--light-purple);box-shadow:var(--shadow);padding:.75rem 0}
.navbar-brand{font-weight:700;font-size:1.35rem;
  background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent}
.nav-link{color:var(--text-light)!important;font-weight:600;padding:.5rem .85rem!important;
          border-radius:10px;transition:.25s}
.nav-link:hover{color:#fff!important;background:linear-gradient(135deg,rgba(138,43,226,.15),rgba(106,13,173,.25))}
.btn-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));
             border:none;color:#fff;font-weight:600;border-radius:10px;box-shadow:var(--shadow)}
.btn-primary:hover{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple))}
.dropdown-menu{background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray));
               border:1px solid var(--light-gray);border-radius:12px;box-shadow:var(--shadow);padding:.5rem}
.dropdown-item{color:var(--text-light);padding:.6rem 1rem;border-radius:8px;font-weight:500}
.dropdown-item:hover{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));color:#fff}
.dropdown-divider{border-color:var(--light-gray)}
.profile-toggle{color:var(--text-lighter)!important;font-weight:600;border-radius:8px;padding:.5rem .75rem}
.profile-toggle:hover{background:linear-gradient(135deg,rgba(138,43,226,.2),rgba(106,13,173,.25))}
.avatar{width:32px;height:32px;border-radius:50%;object-fit:cover;margin-right:.5rem}
@media(max-width:576px){
  .navbar-brand{font-size:1.2rem}
  .dropdown-toggle span.username{display:none}
}
</style>
</head>
<body>

<?php if ($is_admin): ?>
  <!-- ADMIN: minimal (logo + profil) -->
  <nav class="navbar navbar-dark sticky-top">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
      <a class="navbar-brand" href="<?php echo $brand_admin_url; ?>">
        <i class="fas fa-crown me-2"></i>Jashub Admin
      </a>
      <div class="dropdown">
        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center profile-toggle" data-bs-toggle="dropdown">
          <img class="avatar" src="https://ui-avatars.com/api/?name=<?php echo urlencode($username); ?>&background=6a0dad&color=fff" alt="User">
          <span class="username"><?php echo $username; ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?php echo $to_admin; ?>settings.php"><i class="fas fa-cog me-2"></i>Pengaturan</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="<?php echo $to_auth; ?>auth/logout.php"><i class="fas fa-right-from-bracket me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

<?php elseif ($is_user): ?>
  <!-- USER: kompak (logo + quick links + profil) -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid px-4">
      <a class="navbar-brand" href="<?php echo $brand_user_url; ?>">
        <i class="fas fa-crown me-2"></i>Jashub User
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUser">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="navUser" class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="<?php echo $to_user; ?>dashboard.php"><i class="fas fa-gauge-high me-1"></i>Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $to_user; ?>topup.php"><i class="fas fa-wallet me-1"></i>Top Up</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $to_user; ?>history.php"><i class="fas fa-clock-rotate-left me-1"></i>Riwayat</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $to_user; ?>profile.php"><i class="fas fa-user-pen me-1"></i>Profil</a></li>
        </ul>
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle d-flex align-items-center profile-toggle" data-bs-toggle="dropdown">
              <img class="avatar" src="https://ui-avatars.com/api/?name=<?php echo urlencode($username); ?>&background=8a2be2&color=fff" alt="User">
              <span class="username"><?php echo $username; ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?php echo $to_root; ?>index.php?page=products"><i class="fas fa-bag-shopping me-2"></i>Beli Produk</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?php echo $to_auth; ?>auth/logout.php"><i class="fas fa-right-from-bracket me-2"></i>Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

<?php else: ?>
  <!-- GUEST/PUBLIK: header umum -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand" href="<?php echo $brand_public_url; ?>">
        <i class="fas fa-crown me-2"></i>Jashub Premium Store
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublic">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="navPublic" class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="<?php echo $to_root; ?>index.php"><i class="fas fa-home me-1"></i>Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $to_root; ?>index.php?page=products"><i class="fas fa-shopping-bag me-1"></i>Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $to_root; ?>index.php?page=about"><i class="fas fa-circle-info me-1"></i>Tentang Kami</a></li>
        </ul>
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="<?php echo $to_root; ?>index.php?page=login"><i class="fas fa-right-to-bracket me-1"></i>Login</a></li>
          <li class="nav-item"><a class="btn btn-primary" href="<?php echo $to_root; ?>index.php?page=register"><i class="fas fa-user-plus me-1"></i>Daftar</a></li>
        </ul>
      </div>
    </div>
  </nav>
<?php endif; ?>

<div class="main-content">

