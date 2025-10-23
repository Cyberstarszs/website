<?php
require_once __DIR__ . '/../config/database.php';
$database = new Database();
$db = $database->getConnection();

$category = isset($_GET['category']) ? $_GET['category'] : '';
$search   = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM products WHERE status='active'";
$params = [];
if ($category !== '') { $query .= " AND category=:category"; $params[':category'] = $category; }
if ($search !== '')   { $query .= " AND (name LIKE :search OR description LIKE :search)"; $params[':search'] = "%$search%"; }
$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);
foreach($params as $k=>$v){ $stmt->bindValue($k,$v); }
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories_stmt = $db->prepare("SELECT DISTINCT category FROM products WHERE status='active'");
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
:root{
  --bg:#0e0f12; --surface:#14161b; --surface-2:#1a1d23; --border:#262a33;
  --text:#d8dde7; --muted:#9aa3b2; --white:#ffffff;
  --accent:#7c4dff; --accent-2:#5a35d6;
  --success:#2ecc71; --danger:#e74c3c; --warning:#f1c40f;
  --radius:14px; --shadow:0 8px 24px rgba(0,0,0,.35); --ring:0 0 0 3px rgba(124,77,255,.15);
}
*{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg);color:var(--text);font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;line-height:1.6}
.products-wrap{min-height:100vh}
.container{max-width:1160px;margin:0 auto;padding:0 20px}
.my-5{margin:64px 0}
.mb-5{margin-bottom:48px}
.mb-4{margin-bottom:24px}
.text-center{text-align:center}
.fw-bold{font-weight:800}
.section-title{font-size:clamp(1.4rem,1rem+1.6vw,2rem);letter-spacing:-.01em;color:var(--white)}
.section-sub{color:var(--muted);max-width:680px;margin:8px auto 0}

/* Toolbar */
.toolbar{position:sticky;top:68px;z-index:5;background:linear-gradient(180deg,rgba(124,77,255,.08),transparent);border:1px solid var(--border);border-radius:14px;padding:18px;backdrop-filter:blur(8px)}
.filters{display:flex;gap:12px}
.form-control,.form-select{width:100%;height:44px;border-radius:12px;border:1px solid var(--border);background:var(--surface-2);color:var(--text);padding:0 14px;font-size:.95rem;transition:border-color .15s ease,box-shadow .15s ease}
.form-control::placeholder{color:#7e8795}
.form-control:focus,.form-select:focus{outline:none;border-color:var(--accent);box-shadow:var(--ring)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;height:44px;padding:0 16px;border-radius:12px;border:1px solid transparent;font-weight:650;font-size:.95rem;cursor:pointer;transition:transform .12s ease,box-shadow .12s ease,background .12s ease,border-color .12s ease;text-decoration:none;white-space:nowrap}
.btn-primary{background:linear-gradient(180deg,var(--accent) 0%,var(--accent-2) 100%);color:#fff;box-shadow:var(--shadow)}
.btn-primary:hover{transform:translateY(-2px);box-shadow:var(--shadow),var(--ring)}
.btn-outline{background:transparent;color:var(--text);border-color:var(--border)}
.btn-outline:hover{border-color:var(--accent);color:#fff;background:rgba(124,77,255,.12);box-shadow:var(--ring)}
.btn-secondary{background:#2a2f39;color:#cfd6e3;border:1px solid var(--border)}
.btn-sm{height:36px;padding:0 12px;font-size:.9rem}

/* Info pills */
.alert{display:flex;align-items:center;gap:10px;flex-wrap:wrap;border:1px solid var(--border);background:linear-gradient(180deg,rgba(124,77,255,.06),rgba(124,77,255,.03));padding:12px 14px;border-radius:12px}
.alert .pill{display:inline-flex;align-items:center;height:28px;padding:0 12px;border-radius:999px;border:1px solid var(--border);background:#11141a;color:var(--text);font-size:.8rem;font-weight:700;letter-spacing:.02em}

/* === GRID FLEX CENTERED === */
.grid{
  display:flex;
  flex-wrap:wrap;
  gap:20px;
  justify-content:center;     /* selalu center di PC & mobile */
  align-items:stretch;
}
.grid > .card{
  flex: 0 1 320px;            /* lebar ideal */
  max-width: 340px;           /* cegah melebar di layar super lebar */
  width: 100%;
}

/* Card */
.card{background:linear-gradient(180deg,var(--surface) 0%,var(--surface-2) 100%);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);display:flex;flex-direction:column;overflow:hidden;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.card:hover{transform:translateY(-6px);border-color:rgba(124,77,255,.45);box-shadow:0 14px 40px rgba(124,77,255,.12),var(--shadow)}
.card-media{height:160px;display:grid;place-items:center;background:radial-gradient(120px 120px at 20% 30%,rgba(124,77,255,.25),transparent 60%),radial-gradient(200px 140px at 90% 20%,rgba(124,77,255,.15),transparent 60%),linear-gradient(180deg,#1a1d24 0%,#13151a 100%);border-bottom:1px solid var(--border)}
.card-media i{font-size:40px;color:#dcd7ff;filter:drop-shadow(0 6px 18px rgba(124,77,255,.35))}
.card-body{padding:20px;display:flex;flex-direction:column;gap:12px}
.card-title{font-size:1.02rem;font-weight:750;color:var(--white);letter-spacing:-.01em}
.card-text{color:var(--muted);font-size:.95rem}
.clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.badges{display:flex;gap:8px}
.badge{display:inline-flex;align-items:center;height:26px;padding:0 10px;border-radius:999px;border:1px solid var(--border);background:#101216;color:var(--text);font-size:.78rem;font-weight:700;letter-spacing:.02em}
.bg-primary{background:rgba(124,77,255,.16);color:#cfc9ff;border-color:rgba(124,77,255,.35)}
.bg-success{background:rgba(46,204,113,.12);color:#baf2d4;border-color:rgba(46,204,113,.35)}
.bg-danger{background:rgba(231,76,60,.12);color:#ffc9c3;border-color:rgba(231,76,60,.35)}
.price{font-weight:800;font-size:1.05rem;color:#e9e6ff}
.card-actions{display:flex;gap:10px}
.card-actions .btn{width:100%}

/* Responsive tweaks */
@media (max-width:768px){
  .container{padding:0 16px}
  .toolbar{top:60px;padding:14px}
  .filters{flex-direction:column}
  .btn{height:42px}
}
</style>

<div class="products-wrap">
  <div class="container my-5">
    <div class="text-center mb-5">
      <h2 class="section-title fw-bold">Katalog Produk Premium</h2>
      <p class="section-sub">Pilih aplikasi premium favorit Anda dengan harga terbaik</p>
    </div>

    <div class="toolbar mb-4">
      <form method="GET">
        <input type="hidden" name="page" value="products">
        <div class="filters">
          <input type="text" name="search" class="form-control" placeholder="Cari nama atau deskripsi produk" value="<?php echo htmlspecialchars($search); ?>">
          <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            <?php foreach($categories as $cat): ?>
              <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat); ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
          <?php if($search !== '' || $category !== ''): ?>
            <a href="index.php?page=products" class="btn btn-outline"><i class="fas fa-undo"></i> Reset</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <?php if($search !== '' || $category !== ''): ?>
      <div class="alert mb-4">
        <i class="fas fa-info-circle"></i>
        <?php if($search !== ''): ?><span class="pill">Pencarian: “<?php echo htmlspecialchars($search); ?>”</span><?php endif; ?>
        <?php if($category !== ''): ?><span class="pill">Kategori: <?php echo htmlspecialchars($category); ?></span><?php endif; ?>
        <a href="index.php?page=products" class="btn btn-sm btn-outline"><i class="fas fa-times"></i> Tampilkan Semua</a>
      </div>
    <?php endif; ?>

    <?php if(count($products) > 0): ?>
      <div class="grid">
        <?php foreach($products as $product): ?>
          <div class="card">
            <div class="card-media">
              <i class="fas fa-<?php 
                echo $product['category'] == 'AI Tools' ? 'robot' :
                     ($product['category'] == 'Design' ? 'paint-brush' :
                     ($product['category'] == 'Entertainment' ? 'film' :
                     ($product['category'] == 'Music' ? 'music' : 'laptop')));
              ?>"></i>
            </div>
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
              <p class="card-text clamp-2"><?php echo htmlspecialchars($product['description']); ?></p>
              <div class="badges">
                <span class="badge bg-primary"><?php echo htmlspecialchars($product['category']); ?></span>
                <span class="badge <?php echo $product['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                  <?php echo $product['stock'] > 0 ? 'Stok: ' . (int)$product['stock'] : 'Stok Habis'; ?>
                </span>
              </div>
              <div class="d-flex align-items-center justify-content-between mt-3">
                <span class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></span>
              </div>
              <div class="card-actions mt-3">
                <?php if(isset($_SESSION['user_id'])): ?>
                  <?php if($product['stock'] > 0): ?>
                    <a href="user/buy.php?product_id=<?php echo (int)$product['id']; ?>" class="btn btn-primary w-100"><i class="fas fa-shopping-cart"></i> Beli Sekarang</a>
                  <?php else: ?>
                    <button class="btn btn-secondary w-100" disabled><i class="fas fa-times"></i> Stok Habis</button>
                  <?php endif; ?>
                <?php else: ?>
                  <a href="index.php?page=login" class="btn btn-primary w-100"><i class="fas fa-sign-in-alt"></i> Login untuk Beli</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty mt-4" style="text-align:center;border:1px dashed var(--border);border-radius:14px;padding:48px;background:linear-gradient(180deg,#12141a,#0e0f12)">
        <div>
          <i class="fas fa-search" style="font-size:48px;color:#cfc9ff"></i>
          <h5 style="color:#cfd3df;margin-top:8px">Produk tidak ditemukan</h5>
          <p style="color:var(--muted)">Coba gunakan kata kunci lain atau reset filter untuk melihat semua produk.</p>
          <a href="index.php?page=products" class="btn btn-primary mt-3"><i class="fas fa-list"></i> Lihat Semua Produk</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
