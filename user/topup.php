<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }
if (($_SESSION['role'] ?? '') !== 'user') { header("Location: ../index.php"); exit(); }

require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

if (!function_exists('esc')) { function esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }

$user_id = (int)$_SESSION['user_id'];
$active  = 'topup';

if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_ok = isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    if (!$csrf_ok) {
        $error = "Sesi tidak valid. Muat ulang halaman.";
    } else {
        $amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
        if ($amount < 10000) {
            $error = "Minimum top up Rp 10.000";
        } else {
            if (isset($_FILES['proof_image']) && isset($_FILES['proof_image']['error']) && $_FILES['proof_image']['error'] === UPLOAD_ERR_OK) {
                $target_dir = dirname(__DIR__) . "/uploads/";
                if (!is_dir($target_dir)) { @mkdir($target_dir, 0777, true); }
                $max_size = 3 * 1024 * 1024;
                if ($_FILES['proof_image']['size'] > $max_size) {
                    $error = "Ukuran file maksimal 3MB";
                } else {
                    $original_name = $_FILES['proof_image']['name'] ?? '';
                    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
                    $allowed_ext = ['jpg','jpeg','png','gif'];
                    $tmp = $_FILES['proof_image']['tmp_name'];
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($tmp);
                    $allowed_mime = ['image/jpeg','image/png','image/gif'];
                    if (!in_array($ext, $allowed_ext, true) || !in_array($mime, $allowed_mime, true)) {
                        $error = "Hanya file gambar (JPG, JPEG, PNG, GIF) yang diizinkan!";
                    } else {
                        $new_filename = "proof_".$user_id."_".time()."_".bin2hex(random_bytes(4)).".".$ext;
                        $target_file = $target_dir.$new_filename;
                        if (move_uploaded_file($tmp, $target_file)) {
                            $q = "INSERT INTO payments (user_id, amount, proof_image) VALUES (:user_id, :amount, :proof_image)";
                            $stmt = $db->prepare($q);
                            $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
                            $stmt->bindValue(':amount', $amount, PDO::PARAM_INT);
                            $stmt->bindValue(':proof_image', $new_filename, PDO::PARAM_STR);
                            if ($stmt->execute()) {
                                $success = "Bukti pembayaran berhasil diupload. Menunggu konfirmasi admin.";
                                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                            } else {
                                $error = "Terjadi kesalahan saat menyimpan data!";
                            }
                        } else {
                            $error = "Terjadi kesalahan saat upload file!";
                        }
                    }
                }
            } else {
                $error = "Silakan pilih bukti transfer!";
            }
        }
    }
}

$stmt = $db->prepare("SELECT id, username, saldo, created_at FROM users WHERE id=:user_id");
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $db->prepare("SELECT site_name, bank_info FROM settings LIMIT 1");
$stmt->execute();
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>
<style>
.page-wrap{min-height:100vh;background:linear-gradient(135deg,var(--black) 0%,var(--dark-gray) 100%)}
.card{background:linear-gradient(145deg,var(--medium-gray) 0%,var(--dark-gray) 100%);border:1px solid var(--light-gray);border-radius:15px;box-shadow:var(--shadow)}
.card-header{background:linear-gradient(135deg,var(--dark-purple) 0%,var(--primary-purple) 100%);border-bottom:1px solid var(--light-purple);border-radius:15px 15px 0 0 !important;padding:1rem 1.25rem}
.card-title{color:#fff;font-weight:600;margin:0;display:flex;align-items:center}
.input-group-text{background:linear-gradient(135deg,var(--dark-purple) 0%,var(--primary-purple) 100%);border:1px solid var(--light-purple);color:#fff}
.form-control{background:var(--medium-gray);border:1px solid var(--light-gray);color:var(--text-light)}
.form-control:focus{background:var(--medium-gray);border-color:var(--light-purple);color:var(--text-light);box-shadow:0 0 0 .2rem rgba(138,43,226,.25)}
.btn-primary{background:linear-gradient(135deg,var(--light-purple) 0%,var(--primary-purple) 100%);border:none}
.btn-primary:hover{background:linear-gradient(135deg,var(--primary-purple) 0%,var(--light-purple) 100%)}
.alert{border:none;border-radius:12px;padding:1rem 1.25rem}
.alert-success{background:linear-gradient(135deg,rgba(39,174,96,.2) 0%,rgba(46,204,113,.1) 100%);border:1px solid rgba(39,174,96,.3);color:#2ecc71}
.alert-danger{background:linear-gradient(135deg,rgba(231,76,60,.2) 0%,rgba(192,57,43,.1) 100%);border:1px solid rgba(231,76,60,.3);color:#e74c3c}
.table-dark{background:transparent;color:var(--text-light)}
.table-striped>tbody>tr:nth-of-type(odd){background-color:rgba(255,255,255,.03)}
.badge.bg-success{background:linear-gradient(135deg,#27ae60 0%,#2ecc71 100%)!important}
.badge.bg-warning{background:linear-gradient(135deg,#f39c12 0%,#f1c40f 100%)!important}
.badge.bg-danger{background:linear-gradient(135deg,#e74c3c 0%,#c0392b 100%)!important}
.preview-wrap{border:1px dashed var(--light-gray);border-radius:10px;padding:.75rem;display:none}
.preview-wrap img{max-width:100%;border-radius:8px}
@media(max-width:768px){.table-responsive{font-size:.9rem}}
</style>

<div class="page-wrap">
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar_user.php'; ?>
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h2 class="m-0"><i class="fas fa-wallet me-2"></i>Top Up Saldo</h2>
                    <div class="text-end">
                        <h6 class="text-muted m-0">Saldo Saat Ini</h6>
                        <h4 class="text-primary m-0">Rp <?php echo number_format((float)$user['saldo'], 0, ',', '.'); ?></h4>
                    </div>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo esc($error); ?></div>
                <?php endif; ?>
                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo esc($success); ?></div>
                <?php endif; ?>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-credit-card me-2"></i>Form Top Up</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" id="topupForm">
                                    <input type="hidden" name="csrf_token" value="<?php echo esc($_SESSION['csrf_token']); ?>">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Jumlah Top Up</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" class="form-control" id="amount" name="amount" min="10000" step="1000" required>
                                        </div>
                                        <div class="form-text">Minimum top up Rp 10.000</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="proof_image" class="form-label">Bukti Transfer</label>
                                        <input type="file" class="form-control" id="proof_image" name="proof_image" accept="image/*" required>
                                        <div class="form-text">Format: JPG, JPEG, PNG, GIF. Maks 3MB</div>
                                    </div>
                                    <div id="preview" class="preview-wrap mb-3">
                                        <small class="text-muted d-block mb-2"><i class="fas fa-image me-1"></i>Preview:</small>
                                        <img id="previewImg" src="#" alt="Preview bukti">
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
                                        <i class="fas fa-upload me-2"></i>Kirim Bukti Transfer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-university me-2"></i>Informasi Rekening</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-success">
                                    <h6 class="alert-heading m-0"><i class="fas fa-info-circle me-2"></i>Instruksi Transfer</h6>
                                    <ol class="mb-0 mt-2">
                                        <li>Transfer ke salah satu rekening di bawah</li>
                                        <li>Jumlah transfer sesuai dengan top up</li>
                                        <li>Upload bukti transfer di form sebelah</li>
                                        <li>Tunggu konfirmasi admin</li>
                                    </ol>
                                </div>
                                <div class="bank-info">
                                    <?php echo nl2br(esc($settings['bank_info'] ?? '')); ?>
                                </div>
                                <div class="mt-4">
                                    <h6>Catatan Penting</h6>
                                    <ul class="small text-muted mb-0">
                                        <li>Proses verifikasi biasanya cepat setelah admin online</li>
                                        <li>Pastikan bukti transfer jelas dan tidak blur</li>
                                        <li>Saldo akan otomatis bertambah setelah dikonfirmasi</li>
                                        <li>Hubungi admin jika ada kendala</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex align-items-center">
                                <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Riwayat Top Up Terbaru</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-dark table-striped align-middle">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jumlah</th>
                                                <th>Status</th>
                                                <th>Bukti</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $q = "SELECT id, amount, status, proof_image, created_at FROM payments WHERE user_id=:uid ORDER BY created_at DESC LIMIT 5";
                                            $st = $db->prepare($q);
                                            $st->bindValue(':uid', $user_id, PDO::PARAM_INT);
                                            $st->execute();
                                            if ($st->rowCount() > 0) {
                                                while ($row = $st->fetch(PDO::FETCH_ASSOC)) {
                                                    $status = $row['status'] ?: 'pending';
                                                    $cls = $status === 'confirmed' ? 'bg-success' : ($status === 'pending' ? 'bg-warning' : 'bg-danger');
                                                    echo '<tr>';
                                                    echo '<td>'.date('d M Y H:i', strtotime($row['created_at'])).'</td>';
                                                    echo '<td>Rp '.number_format((float)$row['amount'], 0, ',', '.').'</td>';
                                                    echo '<td><span class="badge '.$cls.'">'.esc(ucfirst($status)).'</span></td>';
                                                    echo '<td>';
                                                    if (!empty($row['proof_image'])) {
                                                        $href = '../uploads/'.rawurlencode($row['proof_image']);
                                                        echo '<a href="'.$href.'" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye me-1"></i>Lihat</a>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    echo '</td>';
                                                    echo '</tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="4" class="text-center">Belum ada riwayat top up</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('topupForm');
    const amount = document.getElementById('amount');
    const fileInput = document.getElementById('proof_image');
    const submitBtn = document.getElementById('submitBtn');
    const previewWrap = document.getElementById('preview');
    const previewImg = document.getElementById('previewImg');

    fileInput.addEventListener('change', function(){
        if (this.files && this.files[0]) {
            const f = this.files[0];
            const ok = ['image/jpeg','image/png','image/gif'];
            if (ok.indexOf(f.type) === -1) { previewWrap.style.display='none'; return; }
            const reader = new FileReader();
            reader.onload = e => { previewImg.src = e.target.result; previewWrap.style.display = 'block'; };
            reader.readAsDataURL(f);
        } else { previewWrap.style.display='none'; }
    });

    form.addEventListener('submit', function(e){
        const val = parseInt(amount.value || '0', 10);
        if (val < 10000){ e.preventDefault(); alert('Minimum top up Rp 10.000'); amount.focus(); return; }
        if (!fileInput.files.length){ e.preventDefault(); alert('Silakan pilih bukti transfer'); return; }
        const file = fileInput.files[0];
        const okTypes = ['image/jpeg','image/png','image/gif'];
        if (okTypes.indexOf(file.type) === -1){ e.preventDefault(); alert('Format harus JPG/PNG/GIF'); return; }
        if (file.size > 3*1024*1024){ e.preventDefault(); alert('Ukuran file maksimal 3MB'); return; }
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
    });
});
</script>
