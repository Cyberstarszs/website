<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once "../config/database.php";
$database = new Database();
$db = $database->getConnection();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrf_token = $_SESSION['csrf_token'];

function sanitize($v){ return is_array($v) ? array_map('sanitize',$v) : htmlspecialchars(trim((string)$v),ENT_QUOTES,'UTF-8'); }

$action = isset($_GET['action']) ? trim($_GET['action']) : '';
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$get_csrf = isset($_GET['csrf']) ? $_GET['csrf'] : '';

if ($action === 'delete' && $product_id > 0 && hash_equals($csrf_token, $get_csrf)) {
    $stmt = $db->prepare("DELETE FROM products WHERE id=:id");
    $stmt->bindValue(':id', $product_id, PDO::PARAM_INT);
    if ($stmt->execute()) { $success = "Produk berhasil dihapus!"; } else { $error = "Gagal menghapus produk."; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_csrf = $_POST['csrf'] ?? '';
    if (!hash_equals($csrf_token, $post_csrf)) { $error = "Token tidak valid."; }
    else {
        $name = sanitize($_POST['name'] ?? '');
        $price = (int)($_POST['price'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $category = sanitize($_POST['category'] ?? '');
        $stock = (int)($_POST['stock'] ?? 0);
        $status = sanitize($_POST['status'] ?? 'inactive');
        $pid = isset($_POST['product_id']) && $_POST['product_id'] !== '' ? (int)$_POST['product_id'] : 0;

        if ($pid > 0) {
            $stmt = $db->prepare("UPDATE products SET name=:name, price=:price, description=:description, category=:category, stock=:stock, status=:status WHERE id=:id");
            $stmt->bindValue(':id', $pid, PDO::PARAM_INT);
            $success_msg = "Produk berhasil diupdate!";
        } else {
            $stmt = $db->prepare("INSERT INTO products (name, price, description, category, stock, status) VALUES (:name, :price, :description, :category, :stock, :status)");
            $success_msg = "Produk berhasil ditambahkan!";
        }
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':price', $price, PDO::PARAM_INT);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':category', $category);
        $stmt->bindValue(':stock', $stock, PDO::PARAM_INT);
        $stmt->bindValue(':status', $status);

        if ($stmt->execute()) { $success = $success_msg; } else { $error = "Terjadi kesalahan!"; }
    }
}

$edit_product = null;
if ($action === 'edit' && $product_id > 0) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id=:id");
    $stmt->bindValue(':id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
    $edit_product = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

$stmt = $db->prepare("SELECT * FROM products ORDER BY created_at DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include '../includes/header.php'; ?>

<style>
:root{
    --black:#0f0f0f;--dark-gray:#1c1c1c;--medium-gray:#2b2b2b;--light-gray:#3d3d3d;
    --text-light:#cfcfcf;--text-lighter:#fff;--light-purple:#a78bfa;--primary-purple:#7c3aed;
    --shadow:0 2px 6px rgba(0,0,0,.4);--shadow-hover:0 8px 20px rgba(0,0,0,.6)
}
body{background:var(--black);color:var(--text-light)}
.products-management{min-height:100vh}
.card{background:linear-gradient(145deg,var(--medium-gray),var(--dark-gray));border:1px solid var(--light-gray);border-radius:14px;box-shadow:var(--shadow);transition:.3s}
.card:hover{transform:translateY(-3px);box-shadow:var(--shadow-hover);border-color:var(--light-purple)}
.card-header{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));color:#fff;border-radius:14px 14px 0 0}
.card-title{margin:0;display:flex;align-items:center;font-weight:600}
.form-label{color:var(--text-lighter);font-weight:600}
.form-control,.form-select{background:var(--medium-gray);border:1px solid var(--light-gray);color:var(--text-light);border-radius:10px;padding:.7rem 1rem}
.form-control:focus,.form-select:focus{background:var(--medium-gray);border-color:var(--light-purple);color:var(--text-light);box-shadow:0 0 0 .2rem rgba(124,58,237,.25)}
.btn{border:none;border-radius:10px;font-weight:600;padding:.7rem 1.2rem}
.btn-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple));color:#fff}
.btn-primary:hover{transform:translateY(-2px);box-shadow:var(--shadow-hover)}
.btn-secondary{background:linear-gradient(135deg,#6c757d,#495057);color:#fff}
.btn-warning{background:linear-gradient(135deg,#f39c12,#f1c40f);color:#fff}
.btn-danger{background:linear-gradient(135deg,#e74c3c,#c0392b);color:#fff}
.alert{border:none;border-radius:12px;padding:1rem 1.25rem;backdrop-filter:blur(6px);margin-bottom:1rem}
.alert-success{background:linear-gradient(135deg,rgba(39,174,96,.2),rgba(46,204,113,.1));border:1px solid rgba(39,174,96,.3);color:#2ecc71}
.alert-danger{background:linear-gradient(135deg,rgba(231,76,60,.2),rgba(192,57,43,.1));border:1px solid rgba(231,76,60,.3);color:#e74c3c}
.table-responsive{border-radius:0 0 12px 12px;overflow:hidden}
.table-dark{background:transparent;color:var(--text-light)}
.table-dark tbody tr:nth-child(odd){background-color:rgba(255,255,255,.03)}
.table-hover tbody tr:hover{background-color:rgba(124,58,237,.12)}
.table th{background:linear-gradient(135deg,var(--primary-purple),var(--light-purple));color:#fff;border:none;text-transform:uppercase;font-size:.8rem;letter-spacing:.5px}
.badge{font-size:.72rem;padding:.45em .6em;border-radius:8px;font-weight:700;letter-spacing:.3px}
.bg-primary{background:linear-gradient(135deg,var(--light-purple),var(--primary-purple))!important}
.bg-success{background:linear-gradient(135deg,#27ae60,#2ecc71)!important}
.bg-warning{background:linear-gradient(135deg,#f39c12,#f1c40f)!important}
.bg-danger{background:linear-gradient(135deg,#e74c3c,#c0392b)!important}
.bg-secondary{background:linear-gradient(135deg,#7f8c8d,#95a5a6)!important}
.btn-group-sm .btn{padding:.45rem .65rem}
@media(max-width:768px){
    main{padding:1rem!important}
    .table-responsive{font-size:.9rem}
}
</style>

<div class="products-management">
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><i class="fas fa-box me-2"></i>Kelola Produk</h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="btn btn-sm btn-outline-secondary"><i class="fas fa-cube me-1"></i><?php echo count($products); ?> Produk</span>
                    </div>
                </div>

                <?php if(isset($success)): ?><div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo $success; ?></div><?php endif; ?>
                <?php if(isset($error)): ?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?></div><?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="card-title"><i class="fas fa-<?php echo $edit_product ? 'edit' : 'plus'; ?> me-2"></i><?php echo $edit_product ? 'Edit Produk' : 'Tambah Produk'; ?></h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" id="productForm" novalidate>
                                    <input type="hidden" name="csrf" value="<?php echo $csrf_token; ?>">
                                    <?php if($edit_product): ?><input type="hidden" name="product_id" value="<?php echo (int)$edit_product['id']; ?>"><?php endif; ?>

                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nama Produk</label>
                                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $edit_product ? $edit_product['name'] : ''; ?>" required maxlength="150" placeholder="Masukkan nama produk">
                                    </div>

                                    <div class="mb-3">
                                        <label for="price" class="form-label">Harga</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" class="form-control" id="price" name="price" value="<?php echo $edit_product ? (int)$edit_product['price'] : ''; ?>" required min="0" step="1" placeholder="0">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" required placeholder="Masukkan deskripsi produk"><?php echo $edit_product ? $edit_product['description'] : ''; ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="category" class="form-label">Kategori</label>
                                        <select class="form-select" id="category" name="category" required>
                                            <option value="">Pilih Kategori</option>
                                            <?php
                                            $cats = ['AI Tools'=>'robot','Design'=>'paint-brush','Entertainment'=>'film','Music'=>'music','Productivity'=>'laptop'];
                                            $cur = $edit_product['category'] ?? '';
                                            foreach($cats as $k=>$icon){
                                                $sel = $cur===$k?'selected':'';
                                                echo "<option value=\"$k\" $sel>$k</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="stock" class="form-label">Stok</label>
                                                <input type="number" class="form-control" id="stock" name="stock" value="<?php echo $edit_product ? (int)$edit_product['stock'] : 0; ?>" required min="0" step="1" placeholder="0">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status" required>
                                                    <option value="active" <?php echo ($edit_product && $edit_product['status']==='active')?'selected':''; ?>>Aktif</option>
                                                    <option value="inactive" <?php echo ($edit_product && $edit_product['status']==='inactive')?'selected':''; ?>>Nonaktif</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100 py-2"><i class="fas fa-save me-2"></i><?php echo $edit_product ? 'Update Produk' : 'Tambah Produk'; ?></button>
                                    <?php if($edit_product): ?><a href="products.php" class="btn btn-secondary w-100 mt-2 py-2"><i class="fas fa-times me-2"></i>Batal Edit</a><?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="card-title"><i class="fas fa-list me-2"></i>Daftar Produk <span class="badge bg-primary ms-2"><?php echo count($products); ?></span></h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-dark table-striped table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>Nama Produk</th>
                                                <th>Harga</th>
                                                <th>Kategori</th>
                                                <th>Stok</th>
                                                <th>Status</th>
                                                <th style="width:120px">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($products): ?>
                                                <?php foreach($products as $p): ?>
                                                    <tr>
                                                        <td>
                                                            <div class="fw-bold"><?php echo htmlspecialchars($p['name'],ENT_QUOTES,'UTF-8'); ?></div>
                                                            <small class="text-muted"><?php echo htmlspecialchars(mb_strimwidth($p['description'],0,60,'...','UTF-8'),ENT_QUOTES,'UTF-8'); ?></small>
                                                        </td>
                                                        <td><span class="fw-bold text-success">Rp <?php echo number_format((int)$p['price'],0,',','.'); ?></span></td>
                                                        <td>
                                                            <?php
                                                                $icon = 'laptop';
                                                                if ($p['category']==='AI Tools') $icon='robot';
                                                                elseif ($p['category']==='Design') $icon='paint-brush';
                                                                elseif ($p['category']==='Entertainment') $icon='film';
                                                                elseif ($p['category']==='Music') $icon='music';
                                                            ?>
                                                            <span class="badge bg-primary"><i class="fas fa-<?php echo $icon; ?> me-1"></i><?php echo htmlspecialchars($p['category'],ENT_QUOTES,'UTF-8'); ?></span>
                                                        </td>
                                                        <td><span class="badge bg-<?php echo ((int)$p['stock']>0)?'success':'danger'; ?>"><i class="fas fa-<?php echo ((int)$p['stock']>0)?'check':'times'; ?> me-1"></i><?php echo (int)$p['stock']; ?></span></td>
                                                        <td><span class="badge bg-<?php echo ($p['status']==='active')?'success':'secondary'; ?>"><i class="fas fa-<?php echo ($p['status']==='active')?'play':'pause'; ?> me-1"></i><?php echo ucfirst($p['status']); ?></span></td>
                                                        <td>
                                                            <div class="btn-group btn-group-sm">
                                                                <a href="products.php?action=edit&id=<?php echo (int)$p['id']; ?>" class="btn btn-warning" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                                                <a href="products.php?action=delete&id=<?php echo (int)$p['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-danger btn-del" data-name="<?php echo htmlspecialchars($p['name'],ENT_QUOTES,'UTF-8'); ?>" data-bs-toggle="tooltip" title="Hapus"><i class="fas fa-trash"></i></a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="6" class="text-center py-4">
                                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                                        <div class="text-muted">Belum ada produk</div>
                                                        <small class="text-muted">Gunakan form di samping untuk menambahkan produk pertama</small>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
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

<script>
document.addEventListener('DOMContentLoaded',function(){
    var tooltipTriggerList=[].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(el){return new bootstrap.Tooltip(el);});
    const form=document.getElementById('productForm');
    if(form){
        form.addEventListener('submit',function(e){
            const price=parseInt(document.getElementById('price').value||0,10);
            const stock=parseInt(document.getElementById('stock').value||0,10);
            if(price<0){e.preventDefault();alert('Harga tidak boleh negatif');}
            else if(stock<0){e.preventDefault();alert('Stok tidak boleh negatif');}
        });
    }
    document.querySelectorAll('.btn-del').forEach(function(btn){
        btn.addEventListener('click',function(e){
            const name=this.getAttribute('data-name')||'produk';
            if(!confirm('Yakin ingin menghapus '+name+'?')){ e.preventDefault(); }
        });
    });
    document.querySelectorAll('tbody tr').forEach(function(row,i){ row.style.animation='fadeIn .4s ease-out'; row.style.animationDelay=(i*0.06)+'s'; });
});
</script>
