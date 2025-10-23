<?php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once __DIR__ . '/../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    $query = "SELECT * FROM users WHERE username=:username OR email=:username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    if($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if(password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = time();
            if($user['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit();
        }
    }
    $error = "Username atau password salah!";
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
:root{
  --bg:#0e0f12;
  --surface:#14161b;
  --surface-2:#1a1d23;
  --border:#262a33;
  --text:#d8dde7;
  --muted:#9aa3b2;
  --white:#ffffff;
  --accent:#7c4dff;
  --accent-2:#5a35d6;
  --shadow:0 8px 24px rgba(0,0,0,.35);
  --ring:0 0 0 3px rgba(124,77,255,.18);
  --success:#2ecc71;
  --danger:#e74c3c;
}
.login-page{min-height:100vh;background:var(--bg);display:flex;align-items:center;padding:48px 0;color:var(--text)}
.login-page .container{max-width:1120px;margin:0 auto;padding:0 20px}
.wrap{display:grid;grid-template-columns:1fr;gap:24px;justify-items:center}
.card-login{width:100%;max-width:440px;background:linear-gradient(180deg,var(--surface) 0%,var(--surface-2) 100%);border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow);overflow:hidden;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.card-login:hover{transform:translateY(-4px);border-color:rgba(124,77,255,.45);box-shadow:0 14px 40px rgba(124,77,255,.12),var(--shadow)}
.head{padding:28px 24px;border-bottom:1px solid var(--border);background:linear-gradient(180deg,rgba(124,77,255,.14),rgba(124,77,255,.06))}
.title{margin:0;font-weight:800;letter-spacing:-.01em;color:#fff;font-size:1.35rem;display:flex;align-items:center;gap:10px}
.subtitle{margin:6px 0 0;color:var(--muted);font-size:.95rem}
.body{padding:24px}
.alert{border-radius:12px;border:1px solid rgba(231,76,60,.35);background:rgba(231,76,60,.12);color:#ffb1a8;padding:12px 14px;margin-bottom:14px;display:flex;gap:8px;align-items:flex-start}
.form-label{display:flex;gap:8px;align-items:center;color:#eaeafa;font-weight:700;margin:10px 0 8px;font-size:.92rem}
.group{display:flex;border:1px solid var(--border);border-radius:12px;overflow:hidden;background:#101216}
.group:focus-within{border-color:var(--accent);box-shadow:var(--ring)}
.pre{display:grid;place-items:center;width:46px;background:linear-gradient(180deg,var(--accent) 0%,var(--accent-2) 100%);color:#fff}
.input{flex:1;min-width:0;background:transparent;border:0;outline:0;color:var(--text);padding:12px 14px;font-size:.95rem}
.input::placeholder{color:#7e8795}
.toggle{background:transparent;border:0;color:var(--muted);padding:0 12px;cursor:pointer}
.toggle:hover{color:#eaeafa}
.features{display:flex;justify-content:space-between;align-items:center;margin:12px 2px 0;font-size:.85rem;color:var(--muted)}
.remember{display:flex;gap:8px;align-items:center}
.remember input{accent-color:#7c4dff}
.link{color:#cfc9ff;text-decoration:none}
.link:hover{color:#fff}
.btn-login{width:100%;height:46px;display:inline-flex;align-items:center;justify-content:center;gap:10px;margin-top:14px;border:0;border-radius:12px;background:linear-gradient(180deg,var(--accent) 0%,var(--accent-2) 100%);color:#fff;font-weight:750;box-shadow:var(--shadow);cursor:pointer;transition:transform .12s ease,box-shadow .12s ease}
.btn-login:hover{transform:translateY(-2px);box-shadow:var(--shadow),var(--ring)}
.btn-login.loading{position:relative;color:transparent}
.btn-login.loading:after{content:"";position:absolute;width:20px;height:20px;border-radius:50%;border:2px solid rgba(255,255,255,.35);border-top-color:#fff;animation:spin 1s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.register{margin-top:18px;padding-top:18px;border-top:1px solid var(--border);text-align:center;color:var(--muted);font-size:.94rem}
.register a{color:#cfc9ff;font-weight:700;text-decoration:none;position:relative}
.register a:hover{color:#fff}
.safety{text-align:center;color:var(--muted);font-size:.85rem}
@media(max-width:640px){
  .login-page{padding:28px 0}
  .head{padding:22px}
  .body{padding:20px}
  .title{font-size:1.2rem}
}
</style>

<div class="login-page">
  <div class="container">
    <div class="wrap">
      <div class="card-login">
        <div class="head">
          <h3 class="title"><i class="fas fa-sign-in-alt"></i>Login ke Akun Anda</h3>
          <p class="subtitle">Masuk untuk mengakses dashboard Anda</p>
        </div>
        <div class="body">
          <?php if(isset($error)): ?>
            <div class="alert"><i class="fas fa-exclamation-triangle"></i><span><?php echo $error; ?></span></div>
          <?php endif; ?>

          <form method="POST" id="loginForm" novalidate>
            <label for="username" class="form-label"><i class="fas fa-user"></i>Username atau Email</label>
            <div class="group">
              <div class="pre"><i class="fas fa-user"></i></div>
              <input class="input" type="text" id="username" name="username" placeholder="Masukkan username atau email" required autocomplete="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <label for="password" class="form-label" style="margin-top:14px"><i class="fas fa-lock"></i>Password</label>
            <div class="group">
              <div class="pre"><i class="fas fa-lock"></i></div>
              <input class="input" type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
              <button type="button" class="toggle" id="passwordToggle"><i class="fas fa-eye"></i></button>
            </div>

            <div class="features">
              <label class="remember"><input type="checkbox" id="remember" name="remember">Ingat saya</label>
              <a class="link" href="forgot-password.php">Lupa password?</a>
            </div>

            <button type="submit" class="btn-login" id="loginButton"><i class="fas fa-right-to-bracket"></i>Login</button>
          </form>

          <div class="register">
            <p>Belum punya akun? <a href="index.php?page=register">Daftar akun baru di sini</a></p>
          </div>
        </div>
      </div>

      <p class="safety"><i class="fas fa-shield-alt"></i> Data Anda terlindungi dan aman bersama kami</p>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
  const loginForm=document.getElementById('loginForm');
  const loginButton=document.getElementById('loginButton');
  const passwordToggle=document.getElementById('passwordToggle');
  const passwordInput=document.getElementById('password');

  passwordToggle.addEventListener('click',function(){
    const t=passwordInput.type==='password'?'text':'password';
    passwordInput.type=t;
    this.innerHTML=t==='password'?'<i class="fas fa-eye"></i>':'<i class="fas fa-eye-slash"></i>';
  });

  loginForm.addEventListener('submit',function(e){
    loginButton.classList.add('loading');
    loginButton.disabled=true;
    setTimeout(()=>{ if(!loginForm.checkValidity()){ loginButton.classList.remove('loading'); loginButton.disabled=false; } },1200);
  });

  document.querySelectorAll('.input').forEach(inp=>{
    inp.addEventListener('blur',function(){
      if(this.hasAttribute('required')&&this.value.trim()===''){ this.style.boxShadow='0 0 0 2px rgba(231,76,60,.25)'; }
      else{ this.style.boxShadow='none'; }
    });
    inp.addEventListener('input',function(){ this.style.boxShadow='none'; });
  });

  document.getElementById('username')?.focus();

  loginForm.addEventListener('keypress',function(e){
    if(e.key==='Enter'&&!loginButton.disabled){ loginButton.click(); }
  });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
