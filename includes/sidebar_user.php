<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!function_exists('esc')) { function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }

$username = isset($_SESSION['username']) ? esc($_SESSION['username']) : 'User';
$current  = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$map_active = [
  'dashboard' => ['dashboard.php'],
  'buy'       => ['buy.php'],
  'topup'     => ['topup.php','topup_confirm.php','purchase.php'],
  'history'   => ['history.php','invoice.php'],
  'profile'   => ['profile.php','profile_security.php']
];

function active_cls($current, $arr){
  foreach($arr as $f){ if ($current === $f) return 'jsb-active'; }
  return '';
}
?>

<style>
:root{--sb-bg:#0f1014;--sb-surface:#151821;--sb-surface-2:#10131a;--sb-border:#242838;--sb-text:#d7dcee;--sb-muted:#9aa3b2;--sb-accent:#7c4dff;--sb-accent-2:#5a35d6;--sb-ring:0 0 0 3px rgba(124,77,255,.18)}
.jsb-sidebar{background:linear-gradient(180deg,var(--sb-surface) 0%,var(--sb-surface-2) 100%);border-right:1px solid var(--sb-border);min-height:calc(100vh - 64px);padding:0;box-shadow:0 8px 24px rgba(0,0,0,.35)}
.jsb-sticky{position:sticky;top:64px;padding:14px 0}
.jsb-user{display:flex;align-items:center;padding:0 14px 10px}
.jsb-avatar{width:38px;height:38px;border-radius:50%;object-fit:cover;border:1px solid rgba(255,255,255,.12);margin-right:10px}
.jsb-name{font-weight:800;color:#fff;letter-spacing:-.01em}
.jsb-role{font-size:.75rem;color:var(--sb-muted);text-transform:uppercase}
.jsb-section{color:#cfd3e6;font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;border-bottom:1px solid var(--sb-border);padding:6px 14px 10px;opacity:.9}
.jsb-nav{list-style:none;margin:8px 0 0;padding:0 8px;display:flex;flex-direction:column;gap:6px}
.jsb-link{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:12px;color:var(--sb-text);text-decoration:none;font-weight:650;letter-spacing:.01em;border:1px solid transparent;transition:transform .12s ease,box-shadow .12s ease,border-color .12s ease,background .12s ease}
.jsb-link i{width:18px;text-align:center;font-size:.95rem;opacity:.95}
.jsb-link:hover{background:linear-gradient(180deg,rgba(124,77,255,.12),rgba(124,77,255,.06));border-color:rgba(124,77,255,.25);box-shadow:var(--sb-ring);transform:translateX(2px);color:#fff}
.jsb-active{background:linear-gradient(180deg,rgba(124,77,255,.18),rgba(124,77,255,.10));border-color:rgba(124,77,255,.5);box-shadow:0 12px 28px rgba(124,77,255,.12)}
.jsb-active i,.jsb-active span{color:#fff}
.jsb-logout{margin-top:6px}
.jsb-link .badge{margin-left:auto;display:inline-flex;align-items:center;height:20px;padding:0 8px;border-radius:999px;border:1px solid var(--sb-border);background:#0f121a;color:var(--sb-text);font-size:.72rem}
@media (max-width:1199.98px){ .jsb-name{max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis} }
@media (max-width:991.98px){
  .jsb-sidebar{min-height:auto}
  .jsb-nav{gap:5px}
}
.jsb-scroll{max-height:calc(100vh - 64px - 88px);overflow:auto;padding-right:4px}
.jsb-scroll::-webkit-scrollbar{width:10px}
.jsb-scroll::-webkit-scrollbar-track{background:transparent}
.jsb-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.06);border:3px solid transparent;border-radius:999px;background-clip:padding-box}
.jsb-scroll:hover::-webkit-scrollbar-thumb{background:rgba(255,255,255,.14);border:3px solid transparent;border-radius:999px;background-clip:padding-box}
</style>

<nav class="col-md-3 col-lg-2 d-md-block jsb-sidebar">
  <div class="jsb-sticky">
    <div class="jsb-user">
      <img class="jsb-avatar" src="https://ui-avatars.com/api/?name=<?php echo urlencode($username); ?>&background=7c4dff&color=fff" alt="Avatar">
      <div>
        <div class="jsb-name"><?php echo $username; ?></div>
        <div class="jsb-role">User</div>
      </div>
    </div>

    <div class="jsb-section">Menu</div>

    <div class="jsb-scroll">
      <ul class="jsb-nav">
        <li>
          <a class="jsb-link <?php echo active_cls($current,$map_active['dashboard']); ?>" href="dashboard.php"<?php echo active_cls($current,$map_active['dashboard'])?' aria-current="page"':''; ?>>
            <i class="fas fa-gauge-high"></i><span>Dashboard</span>
          </a>
        </li>
        <li>
          <a class="jsb-link <?php echo active_cls($current,$map_active['buy']); ?>" href="buy.php"<?php echo active_cls($current,$map_active['buy'])?' aria-current="page"':''; ?>>
            <i class="fas fa-shopping-bag"></i><span>Belanja Produk</span>
          </a>
        </li>
        <li>
          <a class="jsb-link <?php echo active_cls($current,$map_active['topup']); ?>" href="topup.php"<?php echo active_cls($current,$map_active['topup'])?' aria-current="page"':''; ?>>
            <i class="fas fa-wallet"></i><span>Top Up Saldo</span>
          </a>
        </li>
        <li>
          <a class="jsb-link <?php echo active_cls($current,$map_active['history']); ?>" href="history.php"<?php echo active_cls($current,$map_active['history'])?' aria-current="page"':''; ?>>
            <i class="fas fa-clock-rotate-left"></i><span>Riwayat Transaksi</span>
          </a>
        </li>
        <li>
          <a class="jsb-link <?php echo active_cls($current,$map_active['profile']); ?>" href="profile.php"<?php echo active_cls($current,$map_active['profile'])?' aria-current="page"':''; ?>>
            <i class="fas fa-user-gear"></i><span>Profil</span>
          </a>
        </li>
        <li class="jsb-logout">
          <a class="jsb-link" href="../auth/logout.php" onclick="return confirm('Yakin ingin keluar?')">
            <i class="fas fa-right-from-bracket"></i><span style="color:#ff9a9a">Logout</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
