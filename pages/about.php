<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
:root{
  --bg:#0e0f12; --surface:#14161b; --surface-2:#1a1d23; --border:#262a33;
  --text:#d8dde7; --muted:#9aa3b2; --white:#ffffff;
  --accent:#7c4dff; --accent-2:#5a35d6; --success:#2ecc71;
  --radius:14px; --shadow:0 8px 24px rgba(0,0,0,.35); --ring:0 0 0 3px rgba(124,77,255,.15);
}
.about-page{min-height:100vh;background:var(--bg);color:var(--text)}
.about-page .container{max-width:1160px;margin:0 auto;padding:0 20px}
.about-hero{position:relative;overflow:hidden;padding:72px 0;background:linear-gradient(180deg,rgba(124,77,255,.12),rgba(124,77,255,0))}
.about-hero::after{content:"";position:absolute;inset:-40% -30% auto auto;width:560px;height:560px;border-radius:50%;background:radial-gradient(closest-side,rgba(124,77,255,.22),rgba(124,77,255,0));filter:blur(10px)}
.about-title{font-size:clamp(1.8rem,1.1rem + 3vw,3rem);font-weight:800;letter-spacing:-.02em;color:#fff;margin:0 0 10px}
.about-sub{max-width:760px;margin:0 auto;color:var(--muted);font-size:1.05rem}
.section{margin:64px 0}
.section-header{text-align:center;margin-bottom:28px}
.section-header h2{font-size:clamp(1.4rem,1rem + 1.6vw,2rem);font-weight:800;letter-spacing:-.01em;color:#fff}
.section-header p{color:var(--muted);max-width:680px;margin:8px auto 0}

.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
@media(max-width:992px){.grid-3{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.grid-3{grid-template-columns:1fr}}

.card{background:linear-gradient(180deg,var(--surface) 0%,var(--surface-2) 100%);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease;overflow:hidden}
.card:hover{transform:translateY(-6px);border-color:rgba(124,77,255,.45);box-shadow:0 14px 40px rgba(124,77,255,.12),var(--shadow)}
.card-body{padding:22px}
.card-header{padding:18px 22px;border-bottom:1px solid var(--border);background:linear-gradient(180deg,rgba(124,77,255,.12),rgba(124,77,255,.06))}
.card-title{font-weight:750;color:#fff;font-size:1.05rem;letter-spacing:-.01em;margin:0}
.card-text{color:var(--muted)}
.icon-xl{font-size:42px;display:inline-grid;place-items:center;width:72px;height:72px;border-radius:18px;margin-bottom:14px;background:radial-gradient(60px 60px at 40% 30%,rgba(124,77,255,.25),transparent 60%),linear-gradient(180deg,#1a1d24 0%,#13151a 100%);color:#dcd7ff;filter:drop-shadow(0 6px 18px rgba(124,77,255,.35))}
.badge{display:inline-flex;align-items:center;height:26px;padding:0 10px;border-radius:999px;border:1px solid var(--border);background:#101216;color:var(--text);font-size:.78rem;font-weight:700;letter-spacing:.02em}
.badge.success{background:rgba(46,204,113,.12);color:#baf2d4;border-color:rgba(46,204,113,.35)}

.split{display:grid;grid-template-columns:1.2fr .8fr;gap:20px}
@media(max-width:992px){.split{grid-template-columns:1fr}}

.team{display:grid;grid-template-columns:repeat(2,1fr);gap:20px}
@media(max-width:640px){.team{grid-template-columns:1fr}}

.list{display:grid;gap:10px;margin:12px 0 0}
.list li{display:flex;gap:10px;align-items:flex-start;color:var(--muted)}
.list li i{color:var(--success);margin-top:2px}

.kicker{display:inline-flex;align-items:center;gap:8px;height:28px;padding:0 12px;border-radius:999px;border:1px solid var(--border);background:#101216;color:#cfc9ff;font-weight:700;letter-spacing:.02em;font-size:.78rem}
</style>

<div class="about-page">
  <div class="about-hero">
    <div class="container">
      <div class="section-header" style="margin-bottom:8px">
        <h1 class="about-title">Tentang Jashub Premium Store</h1>
        <p class="about-sub">Platform terpercaya untuk pembelian aplikasi premium dengan harga terjangkau dan dukungan yang responsif.</p>
      </div>
    </div>
  </div>

  <div class="container section">
    <div class="split">
      <div class="card">
        <div class="card-body">
          <span class="kicker"><i class="fas fa-rocket"></i> Visi</span>
          <h3 class="card-title" style="margin-top:10px">Menjadi platform terdepan untuk akses aplikasi premium</h3>
          <p class="card-text" style="margin-top:8px">Mudah diakses, terjangkau, dan terpercaya bagi semua kalangan di Indonesia.</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <span class="kicker"><i class="fas fa-bullseye"></i> Misi</span>
          <ul class="list">
            <li><i class="fas fa-check"></i><span>Menyediakan aplikasi premium berkualitas dengan harga kompetitif.</span></li>
            <li><i class="fas fa-check"></i><span>Layanan cepat, ramah, dan support 24/7.</span></li>
            <li><i class="fas fa-check"></i><span>Transaksi aman dengan garansi jelas.</span></li>
            <li><i class="fas fa-check"></i><span>Pengalaman belanja modern dan nyaman.</span></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="section">
      <div class="section-header">
        <h2>Mengapa Memilih Kami</h2>
        <p>Keunggulan yang kami jaga untuk setiap transaksi Anda.</p>
      </div>
      <div class="grid-3">
        <div class="card">
          <div class="card-body">
            <div class="icon-xl"><i class="fas fa-shield-alt"></i></div>
            <h5 class="card-title">100% Terpercaya</h5>
            <p class="card-text">Produk original dengan garansi replacement. <span class="badge success">Aman</span></p>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <div class="icon-xl"><i class="fas fa-bolt"></i></div>
            <h5 class="card-title">Proses Cepat</h5>
            <p class="card-text">Pengiriman instan setelah pembayaran, tanpa ribet.</p>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <div class="icon-xl"><i class="fas fa-headset"></i></div>
            <h5 class="card-title">Support 24/7</h5>
            <p class="card-text">Tim dukungan siap membantu kapan saja Anda butuh.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="section">
      <div class="split">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title"><i class="fas fa-history me-2"></i>Sejarah Kami</h4>
          </div>
          <div class="card-body">
            <p class="card-text">Jashub Premium Store berdiri tahun 2024 untuk memudahkan akses aplikasi premium berkualitas dengan harga terjangkau.</p>
            <p class="card-text">Kami telah melayani ribuan pelanggan dari berbagai daerah dan terus meningkatkan layanan agar pengalaman belanja Anda selalu maksimal.</p>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <h4 class="card-title"><i class="fas fa-users me-2"></i>Tim Kami</h4>
          </div>
          <div class="card-body">
            <div class="team">
              <div class="card">
                <div class="card-body" style="text-align:center">
                  <div class="icon-xl"><i class="fas fa-user-tie"></i></div>
                  <h6 class="card-title">Founder & CEO</h6>
                  <p class="card-text">Pemimpin visioner dengan pengalaman teknologi.</p>
                </div>
              </div>
              <div class="card">
                <div class="card-body" style="text-align:center">
                  <div class="icon-xl"><i class="fas fa-headset"></i></div>
                  <h6 class="card-title">Customer Support</h6>
                  <p class="card-text">Tim profesional yang responsif 24/7.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
