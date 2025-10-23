<?php include 'includes/header.php'; ?>

<style>
:root {
  --bg: #0e0f12;
  --surface: #15171c;
  --surface-2: #1b1e24;
  --border: #262a33;
  --text: #d8dde7;
  --muted: #9aa3b2;
  --white: #ffffff;
  --accent: #7c4dff;
  --accent-2: #5a35d6;
  --success: #2ecc71;
  --danger: #e74c3c;
  --warning: #f1c40f;
  --shadow: 0 8px 24px rgba(0,0,0,.35), 0 1px 0 rgba(255,255,255,.02) inset;
  --ring: 0 0 0 3px rgba(124,77,255,.15);
  --radius: 14px;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { height: 100%; }
body {
  font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", sans-serif;
  line-height: 1.6;
  color: var(--text);
  background: radial-gradient(1200px 600px at 10% -10%, #1a1d24 0%, rgba(26,29,36,0) 70%), radial-gradient(1000px 500px at 110% 10%, #171a21 0%, rgba(23,26,33,0) 70%), var(--bg);
  -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;
}

.container { max-width: 1160px; margin: 0 auto; padding: 0 20px; }
.row { display: flex; flex-wrap: wrap; margin: 0 -12px; }
.col-12, .col-md-4, .col-md-3, .col-lg-8 { padding: 0 12px; width: 100%; }
.col-md-4 { flex: 0 0 33.3333%; max-width: 33.3333%; }
.col-md-3 { flex: 0 0 25%; max-width: 25%; }
.col-lg-8 { flex: 0 0 66.6667%; max-width: 66.6667%; }
.text-center { text-align: center; }
.my-5 { margin: 64px 0; }
.mb-5 { margin-bottom: 48px; }
.mb-4 { margin-bottom: 24px; }
.mb-3 { margin-bottom: 16px; }
.mt-4 { margin-top: 24px; }
.mt-auto { margin-top: auto; }
.d-flex { display: flex; }
.justify-content-between { justify-content: space-between; }
.justify-content-center { justify-content: center; }
.align-items-center { align-items: center; }
.flex-grow-1 { flex-grow: 1; }
.w-100 { width: 100%; }
.fw-bold { font-weight: 700; }
.lead { font-size: 1.0625rem; color: var(--muted); }
.display-4 { font-size: clamp(2rem, 4vw + .5rem, 3rem); font-weight: 800; line-height: 1.12; letter-spacing: -0.02em; }
.fst-italic { font-style: italic; }

h1, h2, h3, h4, h5, h6 { color: var(--white); letter-spacing: -0.01em; }
p { color: var(--muted); }

.hero-section {
  position: relative;
  padding: clamp(56px, 8vw, 96px) 0;
  background: linear-gradient(180deg, rgba(124,77,255,.1) 0%, rgba(124,77,255,0) 60%);
  overflow: hidden;
  border-bottom: 1px solid var(--border);
}
.hero-section::after {
  content: "";
  position: absolute; inset: -40% -30% auto auto;
  width: 540px; height: 540px; border-radius: 50%;
  background: radial-gradient(closest-side, rgba(124,77,255,.22), rgba(124,77,255,0));
  filter: blur(10px); pointer-events: none;
}
.hero-section h1 { color: var(--white); margin-bottom: 14px; }
.hero-section p { max-width: 720px; margin: 0 auto 28px; font-size: 1.05rem; }
.hero-cta { gap: 12px; }

.btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 10px;
  font-weight: 650; border-radius: 12px; padding: 12px 18px; font-size: 0.98rem;
  border: 1px solid transparent; transition: transform .12s ease, box-shadow .12s ease, background .12s ease, border-color .12s ease;
  text-decoration: none; cursor: pointer; user-select: none; white-space: nowrap;
}
.btn-lg { padding: 14px 22px; font-size: 1rem; border-radius: 14px; }
.btn-primary {
  background: linear-gradient(180deg, var(--accent) 0%, var(--accent-2) 100%);
  color: #fff; box-shadow: var(--shadow);
}
.btn-primary:hover { transform: translateY(-2px); box-shadow: var(--shadow), var(--ring); }
.btn-outline-primary {
  background: transparent; color: var(--text); border-color: var(--border);
}
.btn-outline-primary:hover { border-color: var(--accent); color: #fff; background: rgba(124,77,255,.12); box-shadow: var(--ring); }
.btn-light { background: #f6f7fb; color: #111; }
.btn-light:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }

.card {
  background: linear-gradient(180deg, var(--surface) 0%, var(--surface-2) 100%);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  display: flex; flex-direction: column; height: 100%; overflow: hidden;
  transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
}
.card:hover { transform: translateY(-6px); border-color: rgba(124,77,255,.45); box-shadow: 0 14px 40px rgba(124,77,255,.12), var(--shadow); }
.card-body { padding: 22px; display: flex; flex-direction: column; gap: 14px; }

.product-image {
  height: 160px;
  display: grid; place-items: center;
  background: radial-gradient(120px 120px at 20% 30%, rgba(124,77,255,.25), transparent 60%), radial-gradient(200px 140px at 90% 20%, rgba(124,77,255,.15), transparent 60%), linear-gradient(180deg, #1a1d24 0%, #13151a 100%);
  border-bottom: 1px solid var(--border);
}
.product-image i { font-size: 40px; color: #cfc9ff; filter: drop-shadow(0 6px 18px rgba(124,77,255,.35)); }

.card-title { font-size: 1.05rem; color: var(--white); letter-spacing: -.01em; }
.card-text { color: var(--muted); font-size: .98rem; }
.line-clamp { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

.badge {
  display: inline-flex; align-items: center; height: 28px; padding: 0 12px;
  border-radius: 999px; font-size: .78rem; font-weight: 700; letter-spacing: .02em; line-height: 1;
  border: 1px solid var(--border); background: #101216; color: var(--text);
}
.bg-primary { background: rgba(124,77,255,.16); color: #cfc9ff; border-color: rgba(124,77,255,.35); }
.bg-success { background: rgba(46,204,113,.12); color: #baf2d4; border-color: rgba(46,204,113,.35); }
.bg-danger { background: rgba(231,76,60,.12); color: #ffc9c3; border-color: rgba(231,76,60,.35); }
.text-primary { color: #cfc9ff; }
.text-muted { color: var(--muted) !important; }
.text-warning { color: var(--warning) !important; }

.price { font-weight: 800; font-size: 1.15rem; letter-spacing: -.01em; color: #dcd7ff; }

.features-section .card { background: transparent; border: 1px dashed var(--border); }
.features-section .card:hover { border-color: rgba(124,77,255,.45); }
.features-section i { font-size: 28px; background: linear-gradient(180deg, #dcd7ff, #936cff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

.testimonials-section .card { background: linear-gradient(180deg, var(--surface) 0%, var(--surface-2) 100%); border: 1px solid var(--border); }
.testimonials-section .card .fa-star { margin: 0 1px; }

.section-header h2 { font-size: clamp(1.4rem, 1rem + 1.6vw, 2rem); }
.section-header p { max-width: 680px; margin: 8px auto 0; }

@media (max-width: 992px) {
  .col-lg-8 { flex: 0 0 100%; max-width: 100%; }
  .col-md-3, .col-md-4 { flex: 0 0 50%; max-width: 50%; }
}
@media (max-width: 768px) {
  .container { padding: 0 16px; }
  .hero-section { padding: 56px 0; }
  .col-md-3, .col-md-4 { flex: 0 0 100%; max-width: 100%; }
  .card-body { padding: 18px; }
  .product-image { height: 140px; }
  .display-4 { font-size: clamp(1.75rem, 5vw, 2.25rem); }
  .lead { font-size: .98rem; }
}
@media (prefers-reduced-motion: reduce) {
  * { animation: none !important; transition: none !important; }
}
</style>

<div class="hero-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <h1 class="display-4 fw-bold mb-3">Tempat Terbaik Beli Aplikasi Premium</h1>
        <p class="lead">Dapatkan akses penuh ke aplikasi premium favorit Anda dengan harga terjangkau dan garansi terpercaya</p>
        <div class="d-flex hero-cta justify-content-center mt-4">
          <a href="index.php?page=products" class="btn btn-primary btn-lg">
            <i class="fas fa-shopping-cart"></i> Mulai Belanja
          </a>
          <a href="index.php?page=products" class="btn btn-outline-primary btn-lg">Lihat Katalog</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container my-5">
  <div class="row mb-5">
    <div class="col-12 text-center section-header">
      <h2 class="fw-bold">Produk Populer</h2>
      <p>Pilihan aplikasi premium terbaik dengan harga spesial</p>
    </div>
  </div>
  <div class="row">
    <?php
    require_once "config/database.php";
    $database = new Database();
    $db = $database->getConnection();
    $query = "SELECT * FROM products WHERE status='active' LIMIT 6";
    $stmt = $db->prepare($query);
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '
        <div class="col-md-4 mb-4">
          <div class="card h-100">
            <div class="product-image">
              <i class="fas fa-'.($row['category']=='AI Tools'?'robot':($row['category']=='Design'?'paint-brush':($row['category']=='Entertainment'?'film':'music'))).'"></i>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold">'.$row['name'].'</h5>
              <p class="card-text line-clamp">'.substr($row['description'], 0, 100).'...</p>
              <div class="mt-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="badge bg-primary">'.$row['category'].'</span>
                  <span class="badge '.($row['stock'] > 0 ? 'bg-success' : 'bg-danger').'">'.($row['stock'] > 0 ? 'Stok: ' . $row['stock'] : 'Stok Habis').'</span>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <span class="price">Rp '.number_format($row['price'], 0, ',', '.').'</span>
                </div>
                <a href="index.php?page=products" class="btn btn-primary w-100">
                  <i class="fas fa-shopping-cart"></i> Beli Sekarang
                </a>
              </div>
            </div>
          </div>
        </div>';
    }
    ?>
  </div>
  <div class="row mt-4">
    <div class="col-12 text-center">
      <a href="index.php?page=products" class="btn btn-outline-primary btn-lg">Lihat Semua Produk</a>
    </div>
  </div>
</div>

<div class="container my-5 features-section">
  <div class="row mb-5">
    <div class="col-12 text-center section-header">
      <h2 class="fw-bold">Mengapa Memilih Kami?</h2>
      <p>Fokus pada pengalaman belanja yang aman, cepat, dan memuaskan</p>
    </div>
  </div>
  <div class="row">
    <div class="col-md-3 mb-4 text-center">
      <div class="card">
        <div class="card-body">
          <i class="fas fa-shield-alt mb-3"></i>
          <h5 class="fw-bold">Garansi Aman</h5>
          <p class="text-muted">Garansi replacement jika ada masalah</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4 text-center">
      <div class="card">
        <div class="card-body">
          <i class="fas fa-bolt mb-3"></i>
          <h5 class="fw-bold">Proses Cepat</h5>
          <p class="text-muted">Pengiriman instan setelah pembayaran</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4 text-center">
      <div class="card">
        <div class="card-body">
          <i class="fas fa-headset mb-3"></i>
          <h5 class="fw-bold">Support 24/7</h5>
          <p class="text-muted">Tim support siap membantu kapan saja</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4 text-center">
      <div class="card">
        <div class="card-body">
          <i class="fas fa-tag mb-3"></i>
          <h5 class="fw-bold">Harga Terjangkau</h5>
          <p class="text-muted">Harga kompetitif dengan kualitas premium</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container my-5 testimonials-section">
  <div class="row mb-5">
    <div class="col-12 text-center section-header">
      <h2 class="fw-bold">Testimoni Pelanggan</h2>
      <p>Apa kata mereka tentang Jashub Premium Store</p>
    </div>
  </div>
  <div class="row">
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
          </div>
          <p class="fst-italic">"Pelayanan cepat dan produk berkualitas. Recommended banget! Sudah beli berkali-kali dan selalu puas."</p>
          <strong>- Ahmad R.</strong>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
          </div>
          <p class="fst-italic">"Harga terjangkau dan garansi aman. Admin sangat responsive dan membantu proses dari awal sampai akhir."</p>
          <strong>- Siti M.</strong>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
          </div>
          <p class="fst-italic">"Proses transaksi sangat mudah dan cepat. Produk langsung dikirim setelah pembayaran. Will buy again!"</p>
          <strong>- Budi K.</strong>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
