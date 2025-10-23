<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
if (($_SESSION['role'] ?? '') !== 'user') { header("Location: ../index.php"); exit(); }

require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

if (!function_exists('esc')) { function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }

$user_id = (int)$_SESSION['user_id'];
$active  = 'profile';

if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

function clean($v){ return trim((string)$v); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_ok = isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    if (!$csrf_ok) {
        $error = "Sesi tidak valid. Muat ulang halaman.";
    } else {

        if (isset($_POST['update_profile'])) {
            $username = clean($_POST['username'] ?? '');
            $email    = clean($_POST['email'] ?? '');

            if ($username === '' || $email === '') {
                $error = "Username dan email wajib diisi.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Format email tidak valid.";
            } else {
                $q = "UPDATE users SET username=:u, email=:e WHERE id=:id";
                $st = $db->prepare($q);
                $st->bindValue(':u', $username, PDO::PARAM_STR);
                $st->bindValue(':e', $email, PDO::PARAM_STR);
                $st->bindValue(':id', $user_id, PDO::PARAM_INT);
                if ($st->execute()) {
                    $_SESSION['username'] = $username;
                    $success = "Profil berhasil diupdate!";
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                } else {
                    $error = "Terjadi kesalahan saat update profil.";
                }
            }
        }

        if (isset($_POST['change_password'])) {
            $current_password = $_POST['current_password'] ?? '';
            $new_password     = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            $st = $db->prepare("SELECT password FROM users WHERE id=:id");
            $st->bindValue(':id', $user_id, PDO::PARAM_INT);
            $st->execute();
            $row = $st->fetch(PDO::FETCH_ASSOC);

            if (!$row || !password_verify($current_password, $row['password'])) {
                $error = "Password saat ini salah.";
            } elseif ($new_password !== $confirm_password) {
                $error = "Konfirmasi password tidak cocok.";
            } elseif (strlen($new_password) < 6) {
                $error = "Password baru minimal 6 karakter.";
            } else {
                $hash = password_hash($new_password, PASSWORD_DEFAULT);
                $up = $db->prepare("UPDATE users SET password=:p WHERE id=:id");
                $up->bindValue(':p', $hash, PDO::PARAM_STR);
                $up->bindValue(':id', $user_id, PDO::PARAM_INT);
                if ($up->execute()) {
                    $success = "Password berhasil diubah!";
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                } else {
                    $error = "Terjadi kesalahan saat mengubah password.";
                }
            }
        }
    }
}

$st = $db->prepare("SELECT id, username, email, saldo, created_at FROM users WHERE id=:id");
$st->bindValue(':id', $user_id, PDO::PARAM_INT);
$st->execute();
$user = $st->fetch(PDO::FETCH_ASSOC);

$st2 = $db->prepare("SELECT 
    COUNT(*) AS total_orders,
    COALESCE(SUM(CASE WHEN status='success' THEN amount END),0) AS total_spent
    FROM transactions WHERE user_id=:id");
$st2->bindValue(':id', $user_id, PDO::PARAM_INT);
$st2->execute();
$stats = $st2->fetch(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>
<style>
.page-wrap{min-height:100vh;background:linear-gradient(135deg,var(--black) 0%,var(--dark-gray) 100%)}
.card{background:linear-gradient(145deg,var(--medium-gray) 0%,var(--dark-gray) 100%);border:1px solid var(--light-gray);border-radius:15px;box-shadow:var(--shadow);transition:.25s}
.card:hover{transform:translateY(-3px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.card-header{background:linear-gradient(135deg,var(--dark-purple) 0%,var(--primary-purple) 100%);border-bottom:1px solid var(--light-purple);border-radius:15px 15px 0 0!important;padding:1rem 1.25rem}
.card-title{color:#fff;font-weight:600;margin:0;display:flex;align-items:center}
.form-control{background:var(--medium-gray);border:1px solid var(--light-gray);color:var(--text-light)}
.form-control:focus{background:var(--medium-gray);border-color:var(--light-purple);color:var(--text-light);box-shadow:0 0 0 .2rem rgba(138,43,226,.25)}
.btn-primary{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%);border:none}
.btn-warning{background:linear-gradient(135deg,#f39c12 0%,#f1c40f 100%);border:none}
.alert{border:none;border-radius:12px;padding:1rem 1.25rem}
.alert-success{background:linear-gradient(135deg,rgba(39,174,96,.2) 0%,rgba(46,204,113,.1) 100%);border:1px solid rgba(39,174,96,.3);color:#2ecc71}
.alert-danger{background:linear-gradient(135deg,rgba(231,76,60,.2) 0%,rgba(192,57,43,.1) 100%);border:1px solid rgba(231,76,60,.3);color:#e74c3c}
.stat-mini .card{border:none}
.stat-mini .card.bg-primary{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%)!important}
.stat-mini .card.bg-success{background:linear-gradient(135deg,#27ae60 0%,#2ecc71 100%)!important}
.stat-mini .card.bg-info{background:linear-gradient(135deg,#3498db 0%,#2980b9 100%)!important}
</style>

<div class="page-wrap">
    <div class="container-fluid">
        <div class="row">
            <?php $active='profile'; include '../includes/sidebar_user.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h2 class="m-0"><i class="fas fa-user-edit me-2"></i>Kelola Profil</h2>
                    <div class="text-end">
                        <h6 class="text-muted m-0">Halo, <?php echo esc($user['username']); ?></h6>
                        <small class="text-muted">Member sejak <?php echo date('d M Y', strtotime($user['created_at'])); ?></small>
                    </div>
                </div>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo esc($success); ?></div>
                <?php endif; ?>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo esc($error); ?></div>
                <?php endif; ?>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-user me-2"></i>Informasi Profil</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" autocomplete="off">
                                    <input type="hidden" name="csrf_token" value="<?php echo esc($_SESSION['csrf_token']); ?>">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" value="<?php echo esc($user['username']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?php echo esc($user['email']); ?>" required>
                                    </div>
                                    <button type="submit" name="update_profile" class="btn btn-primary w-100">
                                        <i class="fas fa-save me-2"></i>Update Profil
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-lock me-2"></i>Ubah Password</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" autocomplete="off">
                                    <input type="hidden" name="csrf_token" value="<?php echo esc($_SESSION['csrf_token']); ?>">
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Password Saat Ini</label>
                                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">Password Baru</label>
                                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                                        <div class="form-text">Minimal 6 karakter</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    </div>
                                    <button type="submit" name="change_password" class="btn btn-warning w-100 text-dark">
                                        <i class="fas fa-key me-2"></i>Ubah Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 stat-mini">
                        <div class="row g-3 mt-1">
                            <div class="col-md-4">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h4 class="m-0">Rp <?php echo number_format((float)$user['saldo'], 0, ',', '.'); ?></h4>
                                        <small>Saldo Tersedia</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h4 class="m-0"><?php echo (int)$stats['total_orders']; ?></h4>
                                        <small>Total Pesanan</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h4 class="m-0">Rp <?php echo number_format((float)$stats['total_spent'], 0, ',', '.'); ?></h4>
                                        <small>Total Belanja</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Aktivitas Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-dark table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Aktivitas</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $qa = $db->prepare("SELECT product_id, status, created_at FROM transactions WHERE user_id=:id ORDER BY created_at DESC LIMIT 5");
                                    $qa->bindValue(':id', $user_id, PDO::PARAM_INT);
                                    $qa->execute();
                                    if ($qa->rowCount() === 0) {
                                        echo '<tr><td colspan="3" class="text-center">Belum ada aktivitas</td></tr>';
                                    } else {
                                        while ($a = $qa->fetch(PDO::FETCH_ASSOC)) {
                                            $cls = $a['status']==='success'?'bg-success':($a['status']==='pending'?'bg-warning':'bg-danger');
                                            echo '<tr>
                                                <td>'.date('d M Y H:i', strtotime($a['created_at'])).'</td>
                                                <td>Pembelian produk #'.(int)$a['product_id'].'</td>
                                                <td><span class="badge '.$cls.'">'.esc($a['status']).'</span></td>
                                            </tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
