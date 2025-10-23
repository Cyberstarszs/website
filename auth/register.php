<?php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once __DIR__ . '/../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $errors = [];
    if(empty($username) || empty($email) || empty($password)) { $errors[] = "Semua field harus diisi!"; }
    if($password !== $confirm_password) { $errors[] = "Password tidak cocok!"; }
    if(strlen($password) < 6) { $errors[] = "Password minimal 6 karakter!"; }
    $query = "SELECT id FROM users WHERE username=:username OR email=:email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    if($stmt->rowCount() > 0) { $errors[] = "Username atau email sudah terdaftar!"; }
    if(empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        if($stmt->execute()) { $success = "Pendaftaran berhasil! Silakan login."; } else { $errors[] = "Terjadi kesalahan saat mendaftar!"; }
    }
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
:root{
  --bg:#0e0f12; --surface:#14161b; --surface-2:#1a1d23; --border:#262a33;
  --text:#d8dde7; --muted:#9aa3b2; --white:#ffffff;
  --accent:#7c4dff; --accent-2:#5a35d6; --success:#2ecc71; --danger:#e74c3c;
  --shadow:0 8px 24px rgba(0,0,0,.35); --ring:0 0 0 3px rgba(124,77,255,.18);
  --radius:16px;
}
.register-page{min-height:100vh;background:var(--bg);display:flex;align-items:center;padding:56px 0;color:var(--text)}
.register-page .container{max-width:1120px;margin:0 auto;padding:0 20px}
.wrap{display:grid;grid-template-columns:1fr;gap:24px;justify-items:center}
.card-register{width:100%;max-width:540px;background:linear-gradient(180deg,var(--surface) 0%,var(--surface-2) 100%);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.card-register:hover{transform:translateY(-4px);border-color:rgba(124,77,255,.45);box-shadow:0 14px 40px rgba(124,77,255,.12),var(--shadow)}
.head{padding:28px 24px;border-bottom:1px solid var(--border);background:linear-gradient(180deg,rgba(124,77,255,.14),rgba(124,77,255,.06))}
.title{margin:0;font-weight:800;letter-spacing:-.01em;color:#fff;font-size:1.4rem;display:flex;align-items:center;gap:10px}
.subtitle{margin:6px 0 0;color:var(--muted);font-size:.96rem}
.body{padding:24px}
.alert{border-radius:12px;padding:12px 14px;margin-bottom:12px;display:flex;gap:8px;align-items:flex-start}
.alert-danger{border:1px solid rgba(231,76,60,.35);background:rgba(231,76,60,.12);color:#ffb1a8}
.alert-success{border:1px solid rgba(46,204,113,.35);background:rgba(46,204,113,.12);color:#baf2d4}
.form-label{display:flex;gap:8px;align-items:center;color:#eaeafa;font-weight:700;margin:12px 0 8px;font-size:.92rem}
.group{display:flex;border:1px solid var(--border);border-radius:12px;overflow:hidden;background:#101216}
.group:focus-within{border-color:var(--accent);box-shadow:var(--ring)}
.pre{display:grid;place-items:center;width:46px;background:linear-gradient(180deg,var(--accent) 0%,var(--accent-2) 100%);color:#fff}
.input{flex:1;min-width:0;background:transparent;border:0;outline:0;color:var(--text);padding:12px 14px;font-size:.95rem}
.input::placeholder{color:#798396}
.help{color:var(--muted);font-size:.85rem;margin-top:6px}
.actions{margin-top:14px}
.btn-register{width:100%;height:46px;display:inline-flex;align-items:center;justify-content:center;gap:10px;border:0;border-radius:12px;background:linear-gradient(180deg,var(--accent) 0%,var(--accent-2) 100%);color:#fff;font-weight:750;box-shadow:var(--shadow);cursor:pointer;transition:transform .12s ease,box-shadow .12s ease}
.btn-register:hover{transform:translateY(-2px);box-shadow:var(--shadow),var(--ring)}
.btn-register.loading{position:relative;color:transparent}
.btn-register.loading:after{content:"";position:absolute;width:20px;height:20px;border-radius:50%;border:2px solid rgba(255,255,255,.35);border-top-color:#fff;animation:spin 1s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.link{color:#cfc9ff;text-decoration:none}
.link:hover{color:#fff}
.footer{margin-top:18px;padding-top:18px;border-top:1px solid var(--border);text-align:center;color:var(--muted);font-size:.94rem}
.tog{background:transparent;border:0;color:var(--muted);padding:0 12px;cursor:pointer}
.tog:hover{color:#eaeafa}
.row-2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:640px){.register-page{padding:32px 0}.head{padding:22px}.body{padding:20px}.title{font-size:1.22rem}.row-2{grid-template-columns:1fr}}
</style>

<div class="register-page">
  <div class="container">
    <div class="wrap">
      <div class="card-register">
        <div class="head">
          <h3 class="title"><i class="fas fa-user-plus"></i>Daftar Akun</h3>
          <p class="subtitle">Buat akun baru untuk mulai bertransaksi</p>
        </div>
        <div class="body">
          <?php if(isset($errors) && count($errors)): ?>
            <?php foreach($errors as $error): ?>
              <div class="alert alert-danger"><i class="fas fa-circle-exclamation"></i><span><?php echo $error; ?></span></div>
            <?php endforeach; ?>
          <?php endif; ?>
          <?php if(isset($success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i><span><?php echo $success; ?></span></div>
          <?php endif; ?>

          <form method="POST" id="registerForm" novalidate>
            <label class="form-label" for="username"><i class="fas fa-user"></i>Username</label>
            <div class="group">
              <div class="pre"><i class="fas fa-user"></i></div>
              <input class="input" type="text" id="username" name="username" placeholder="Masukkan username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <label class="form-label" for="email" style="margin-top:12px"><i class="fas fa-envelope"></i>Email</label>
            <div class="group">
              <div class="pre"><i class="fas fa-envelope"></i></div>
              <input class="input" type="email" id="email" name="email" placeholder="nama@email.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="row-2" style="margin-top:12px">
              <div>
                <label class="form-label" for="password"><i class="fas fa-lock"></i>Password</label>
                <div class="group">
                  <div class="pre"><i class="fas fa-lock"></i></div>
                  <input class="input" type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                  <button class="tog" type="button" id="togglePwd"><i class="fas fa-eye"></i></button>
                </div>
                <div class="help">Minimal 6 karakter</div>
              </div>
              <div>
                <label class="form-label" for="confirm_password"><i class="fas fa-lock"></i>Konfirmasi Password</label>
                <div class="group">
                  <div class="pre"><i class="fas fa-lock"></i></div>
                  <input class="input" type="password" id="confirm_password" name="confirm_password" placeholder="Ulangi password" required>
                  <button class="tog" type="button" id="togglePwd2"><i class="fas fa-eye"></i></button>
                </div>
              </div>
            </div>

            <div class="actions">
              <button type="submit" class="btn-register" id="btnRegister"><i class="fas fa-user-plus"></i>Daftar Sekarang</button>
            </div>
          </form>

          <div class="footer">
            <p>Sudah punya akun? <a class="link" href="index.php?page=login">Login di sini</a></p>
          </div>
        </div>
      </div>

      <p style="text-align:center;color:var(--muted);font-size:.85rem"><i class="fas fa-shield-alt"></i> Data Anda terlindungi dan aman bersama kami</p>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
  const form=document.getElementById('registerForm');
  const btn=document.getElementById('btnRegister');
  const pwd=document.getElementById('password');
  const pwd2=document.getElementById('confirm_password');
  const t1=document.getElementById('togglePwd');
  const t2=document.getElementById('togglePwd2');

  function toggle(el,btn){
    const t=el.type==='password'?'text':'password';
    el.type=t;
    btn.innerHTML=t==='password'?'<i class="fas fa-eye"></i>':'<i class="fas fa-eye-slash"></i>';
  }
  t1.addEventListener('click',()=>toggle(pwd,t1));
  t2.addEventListener('click',()=>toggle(pwd2,t2));

  form.addEventListener('submit',function(){
    btn.classList.add('loading'); btn.disabled=true;
    setTimeout(()=>{ if(!form.checkValidity()){ btn.classList.remove('loading'); btn.disabled=false; } },1000);
  });

  document.querySelectorAll('.input').forEach(i=>{
    i.addEventListener('blur',function(){
      if(this.hasAttribute('required') && this.value.trim()===''){ this.style.boxShadow='0 0 0 2px rgba(231,76,60,.25)'; }
      else{ this.style.boxShadow='none'; }
    });
    i.addEventListener('input',function(){ this.style.boxShadow='none'; });
  });

  document.getElementById('username')?.focus();
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
