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
function clean($v){ return trim((string)$v); }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $post_csrf = $_POST['csrf'] ?? '';
    if(!hash_equals($csrf_token, $post_csrf)){
        $error = "Token tidak valid.";
    }else{
        $site_name    = mb_substr(clean($_POST['site_name'] ?? ''), 0, 150, 'UTF-8');
        $contact_email= clean($_POST['contact_email'] ?? '');
        $bank_info    = mb_substr(clean($_POST['bank_info'] ?? ''), 0, 500, 'UTF-8');
        $banner_text  = mb_substr(clean($_POST['banner_text'] ?? ''), 0, 200, 'UTF-8');
        $footer_text  = mb_substr(clean($_POST['footer_text'] ?? ''), 0, 200, 'UTF-8');

        if(!filter_var($contact_email, FILTER_VALIDATE_EMAIL)){
            $error = "Email tidak valid.";
        }else{
            $stmt = $db->prepare("UPDATE settings SET site_name=:site_name, contact_email=:contact_email, bank_info=:bank_info, banner_text=:banner_text, footer_text=:footer_text WHERE id=1");
            $stmt->bindValue(':site_name',$site_name);
            $stmt->bindValue(':contact_email',$contact_email);
            $stmt->bindValue(':bank_info',$bank_info);
            $stmt->bindValue(':banner_text',$banner_text);
            $stmt->bindValue(':footer_text',$footer_text);
            if($stmt->execute()){
                $success = "Pengaturan berhasil diupdate!";
            }else{
                $error = "Terjadi kesalahan saat update pengaturan!";
            }
        }
    }
}

$stmt = $db->prepare("SELECT * FROM settings LIMIT 1");
$stmt->execute();
$settings = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['site_name'=>'','contact_email'=>'','bank_info'=>'','banner_text'=>'','footer_text'=>''];
?>
<?php include '../includes/header.php'; ?>

<style>
:root{--black:#0f0f0f;--dark-gray:#1c1c1c;--medium-gray:#2b2b2b;--light-gray:#3d3d3d;--text-light:#cfcfcf;--text-lighter:#fff;--light-purple:#a78bfa;--primary-purple:#7c3aed;--shadow:0 2px 6px rgba(0,0,0,.4);--shadow-hover:0 8px 20px rgba(0,0,0,.6)}
body{background:var(--black);color:var(--text-light)}
.settings-page{min-height:100vh}
.card{background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray));border:1px solid var(--light-gray);border-radius:14px;box-shadow:var(--shadow);transition:.3s;margin-bottom:1.25rem}
.card:hover{transform:translateY(-3px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.card-header{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));color:#fff;border-radius:14px 14px 0 0;padding:1.1rem 1.25rem}
.card-title{margin:0;display:flex;align-items:center;font-weight:600}
.card-body{padding:2rem}
.form-label{color:var(--text-lighter);font-weight:600;margin-bottom:.6rem;display:flex;align-items:center}
.form-label i{margin-right:.5rem;color:var(--light-purple);width:16px}
.form-control{background:var(--medium-gray);border:1px solid var(--light-gray);color:var(--text-light);border-radius:10px;padding:.75rem 1rem;transition:.2s;font-size:.95rem}
.form-control:focus{background:var(--medium-gray);border-color:var(--light-purple);color:var(--text-light);box-shadow:0 0 0 .2rem rgba(124,58,237,.25)}
textarea.form-control{resize:vertical;min-height:100px}
.form-text{color:#a0a0a0!important;font-size:.875rem;margin-top:.4rem}
.btn{border:none;border-radius:10px;font-weight:600;padding:.75rem 2rem;display:inline-flex;align-items:center;justify-content:center}
.btn-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));color:#fff;box-shadow:var(--shadow)}
.btn-primary:hover{transform:translateY(-2px);box-shadow:var(--shadow-hover)}
.alert{border:none;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1rem;backdrop-filter:blur(6px)}
.alert-success{background:linear-gradient(135deg,rgba(39,174,96,.2),rgba(46,204,113,.1));border:1px solid rgba(39,174,96,.3);color:#2ecc71}
.alert-danger{background:linear-gradient(135deg,rgba(231,76,60,.2),rgba(192,57,43,.1));border:1px solid rgba(231,76,60,.3);color:#e74c3c}
.list-unstyled li{padding:.5rem 0;color:var(--text-light);border-bottom:1px solid var(--light-gray);display:flex;justify-content:space-between;align-items:center}
.list-unstyled li:last-child{border-bottom:none}
.list-unstyled strong{color:var(--text-lighter);font-weight:600}
.list-unstyled span{color:var(--light-purple);font-weight:500}
.input-group{position:relative}
.input-group .form-control{padding-left:2.5rem}
.input-group .input-icon{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:var(--light-purple);z-index:5}
.char-count{position:absolute;right:1rem;bottom:.5rem;font-size:.75rem;color:#a0a0a0;background:var(--medium-gray);padding:.25rem .5rem;border-radius:4px}
.setting-section{margin-bottom:2rem;padding-bottom:1.5rem;border-bottom:1px solid var(--light-gray)}
.setting-section:last-child{border-bottom:none;margin-bottom:0;padding-bottom:0}
.setting-section-title{color:var(--text-lighter);font-weight:600;margin-bottom:1rem;display:flex;align-items:center}
.setting-section-title i{margin-right:.5rem;color:var(--light-purple)}
.stats-highlight{background:linear-gradient(135deg,rgba(124,58,237,.12),rgba(124,58,237,.06));border-radius:10px;padding:1.5rem;margin-top:1rem}
.form-control.is-valid{border-color:#27ae60}
.form-control.is-invalid{border-color:#e74c3c}
.btn.loading{position:relative;color:transparent}
.btn.loading::after{content:'';position:absolute;top:50%;left:50%;width:20px;height:20px;margin:-10px 0 0 -10px;border:2px solid transparent;border-top:2px solid #fff;border-radius:50%;animation:spin 1s linear infinite}
@keyframes spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.card,.alert{animation:fadeIn .5s ease-out}
@media(max-width:768px){.card-body{padding:1.5rem}.row{flex-direction:column}.col-md-6{margin-bottom:1rem}.btn{width:100%}}
@media(max-width:576px){.card-header{padding:1rem 1.25rem}.card-body{padding:1.25rem}.form-control{padding:.65rem .85rem}.list-unstyled li{flex-direction:column;align-items:flex-start;gap:.25rem}}
</style>

<div class="settings-page">
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><i class="fas fa-cog me-2"></i>Pengaturan Website</h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="btn btn-sm btn-outline-secondary"><i class="fas fa-database me-1"></i>System Active</span>
                    </div>
                </div>

                <?php if(isset($success)): ?><div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo esc($success); ?></div><?php endif; ?>
                <?php if(isset($error)): ?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo esc($error); ?></div><?php endif; ?>

                <div class="card">
                    <div class="card-header"><h5 class="card-title"><i class="fas fa-sliders-h me-2"></i>Konfigurasi Website</h5></div>
                    <div class="card-body">
                        <form method="POST" id="settingsForm" novalidate>
                            <input type="hidden" name="csrf" value="<?php echo $csrf_token; ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="setting-section">
                                        <h6 class="setting-section-title"><i class="fas fa-globe"></i>Informasi Umum</h6>
                                        <div class="mb-4">
                                            <label for="site_name" class="form-label"><i class="fas fa-signature"></i>Nama Website</label>
                                            <div class="input-group">
                                                <i class="fas fa-signature input-icon"></i>
                                                <input type="text" class="form-control" id="site_name" name="site_name" value="<?php echo esc($settings['site_name']); ?>" required maxlength="150" placeholder="Masukkan nama website">
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="contact_email" class="form-label"><i class="fas fa-envelope"></i>Email Kontak</label>
                                            <div class="input-group">
                                                <i class="fas fa-envelope input-icon"></i>
                                                <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?php echo esc($settings['contact_email']); ?>" required placeholder="contact@example.com">
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="banner_text" class="form-label"><i class="fas fa-bullhorn"></i>Teks Banner</label>
                                            <div class="position-relative">
                                                <textarea class="form-control" id="banner_text" name="banner_text" rows="3" maxlength="200" placeholder="Teks yang akan ditampilkan di banner homepage"><?php echo esc($settings['banner_text']); ?></textarea>
                                                <span class="char-count" id="bannerCharCount">0/200</span>
                                            </div>
                                            <div class="form-text">Teks promosi yang ditampilkan di bagian atas website</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="setting-section">
                                        <h6 class="setting-section-title"><i class="fas fa-money-bill-wave"></i>Informasi Pembayaran</h6>
                                        <div class="mb-4">
                                            <label for="bank_info" class="form-label"><i class="fas fa-university"></i>Informasi Rekening</label>
                                            <div class="position-relative">
                                                <textarea class="form-control" id="bank_info" name="bank_info" rows="5" maxlength="500" placeholder="Contoh:&#10;Bank BCA&#10;No. Rek: 1234567890&#10;Atas Nama: John Doe"><?php echo esc($settings['bank_info']); ?></textarea>
                                                <span class="char-count" id="bankCharCount">0/500</span>
                                            </div>
                                            <div class="form-text">Gunakan enter untuk setiap baris informasi rekening. Akan ditampilkan di halaman pembayaran.</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="footer_text" class="form-label"><i class="fas fa-text-height"></i>Teks Footer</label>
                                            <div class="input-group">
                                                <i class="fas fa-text-height input-icon"></i>
                                                <input type="text" class="form-control" id="footer_text" name="footer_text" value="<?php echo esc($settings['footer_text']); ?>" maxlength="200" placeholder="Teks copyright di footer">
                                            </div>
                                            <div class="form-text">Teks yang ditampilkan di bagian footer website</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-2">
                                <button type="submit" class="btn btn-primary px-5" id="saveButton"><i class="fas fa-save me-2"></i>Simpan Pengaturan</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5 class="card-title"><i class="fas fa-info-circle me-2"></i>Informasi Sistem</h5></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-database me-2"></i>Statistik Database</h6>
                                <ul class="list-unstyled">
                                    <?php
                                    $tables = ['users'=>'fas fa-users','products'=>'fas fa-box','transactions'=>'fas fa-exchange-alt','payments'=>'fas fa-money-bill-wave'];
                                    foreach($tables as $t=>$icon){
                                        $st = $db->prepare("SELECT COUNT(*) AS c FROM $t");
                                        $st->execute();
                                        $c = (int)($st->fetch(PDO::FETCH_ASSOC)['c'] ?? 0);
                                        echo "<li><div><i class='$icon me-2'></i><strong>".ucfirst($t).":</strong></div><span>$c records</span></li>";
                                    }
                                    ?>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-server me-2"></i>Informasi Server</h6>
                                <ul class="list-unstyled">
                                    <li><div><strong>PHP Version:</strong></div><span><?php echo esc(phpversion()); ?></span></li>
                                    <li><div><strong>Server Software:</strong></div><span><?php echo esc($_SERVER['SERVER_SOFTWARE'] ?? ''); ?></span></li>
                                    <li><div><strong>Database:</strong></div><span>MySQL</span></li>
                                    <li><div><strong>Last Update:</strong></div><span><?php echo date('d M Y H:i'); ?></span></li>
                                </ul>
                                <div class="stats-highlight mt-4">
                                    <h6><i class="fas fa-chart-line me-2"></i>Status Sistem</h6>
                                    <div class="row text-center">
                                        <div class="col-6"><div class="text-success"><i class="fas fa-check-circle fa-2x mb-2"></i><div>Online</div></div></div>
                                        <div class="col-6"><div class="text-primary"><i class="fas fa-bolt fa-2x mb-2"></i><div>Optimal</div></div></div>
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
    const form=document.getElementById('settingsForm');
    const saveButton=document.getElementById('saveButton');
    const bannerText=document.getElementById('banner_text');
    const bankInfo=document.getElementById('bank_info');
    const bannerCharCount=document.getElementById('bannerCharCount');
    const bankCharCount=document.getElementById('bankCharCount');

    function setCount(el, counter, max){
        const c=(el.value||'').length;
        counter.textContent=`${c}/${max}`;
        if(c>max*0.9){ counter.style.color='#e74c3c'; }
        else if(c>max*0.75){ counter.style.color='#f39c12'; }
        else{ counter.style.color='#a0a0a0'; }
    }

    if(bannerText && bannerCharCount){ setCount(bannerText,bannerCharCount,200); bannerText.addEventListener('input',()=>setCount(bannerText,bannerCharCount,200)); }
    if(bankInfo && bankCharCount){ setCount(bankInfo,bankCharCount,500); bankInfo.addEventListener('input',()=>setCount(bankInfo,bankCharCount,500)); }

    if(form){
        form.addEventListener('submit',function(){
            saveButton.classList.add('loading'); saveButton.disabled=true;
            setTimeout(function(){ saveButton.classList.remove('loading'); saveButton.disabled=false; },1500);
        });
        const inputs=form.querySelectorAll('input, textarea');
        let t;
        inputs.forEach(function(i){
            i.addEventListener('input',function(){
                clearTimeout(t);
                saveButton.innerHTML='<i class="fas fa-save me-2"></i>Menyimpan...';
                saveButton.classList.add('loading');
                t=setTimeout(function(){
                    saveButton.innerHTML='<i class="fas fa-save me-2"></i>Simpan Pengaturan';
                    saveButton.classList.remove('loading');
                },900);
            });
            i.addEventListener('blur',function(){
                if(this.hasAttribute('required') && this.value.trim()===''){ this.classList.add('is-invalid'); }
                else{ this.classList.remove('is-invalid'); this.classList.add('is-valid'); }
            });
        });
    }
});
</script>

<?php include '../includes/footer.php'; ?>
