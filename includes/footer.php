    </div> <!-- end .main-content -->

    <?php if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
    <footer class="footer mt-auto py-5" role="contentinfo">
      <div class="container">
        <div class="row gy-4 align-items-start">
          <!-- Brand & Social -->
          <div class="col-lg-4 col-md-6">
            <h5 class="fw-bold brand-gradient mb-3">
              <i class="fas fa-crown me-2"></i>Jashub Premium Store
            </h5>
            <p class="text-muted mb-3">
              Tempat terbaik untuk mendapatkan aplikasi premium dengan harga terjangkau dan garansi terpercaya.
            </p>

            <div class="d-flex flex-wrap gap-3 social-links" aria-label="Media sosial">
              <a href="#" class="text-light fs-5" aria-label="Facebook" title="Facebook"><i class="fab fa-facebook"></i></a>
              <a href="#" class="text-light fs-5" aria-label="Instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
              <a href="#" class="text-light fs-5" aria-label="Twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
              <a href="#" class="text-light fs-5" aria-label="WhatsApp" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
          </div>

          <!-- Kontak -->
          <div class="col-lg-4 col-md-6">
            <!-- Collapsible header on mobile -->
            <button class="footer-toggle d-md-none w-100 d-flex justify-content-between align-items-center"
                    type="button" data-bs-toggle="collapse" data-bs-target="#footerContact"
                    aria-expanded="false" aria-controls="footerContact">
              <span class="fw-semibold">Kontak Kami</span>
              <i class="fa fa-chevron-down"></i>
            </button>

            <h5 class="fw-bold d-none d-md-block">Kontak Kami</h5>
            <div id="footerContact" class="collapse d-md-block mt-3">
              <ul class="list-unstyled text-muted mb-0">
                <li class="mb-2"><i class="fas fa-envelope me-2"></i> admin@jashubpremium.com</li>
                <li class="mb-2"><i class="fab fa-whatsapp me-2"></i> +62 812-3456-7890</li>
                <li><i class="fas fa-clock me-2"></i> Support 24/7</li>
              </ul>
            </div>
          </div>

          <!-- Link Cepat -->
          <div class="col-lg-4 col-md-6">
            <!-- Collapsible header on mobile -->
            <button class="footer-toggle d-md-none w-100 d-flex justify-content-between align-items-center"
                    type="button" data-bs-toggle="collapse" data-bs-target="#footerQuickLinks"
                    aria-expanded="false" aria-controls="footerQuickLinks">
              <span class="fw-semibold">Link Cepat</span>
              <i class="fa fa-chevron-down"></i>
            </button>

            <h5 class="fw-bold d-none d-md-block">Link Cepat</h5>
            <div id="footerQuickLinks" class="collapse d-md-block mt-3">
              <ul class="list-unstyled mb-0">
                <li class="mb-2"><a href="<?php echo $to_root ?? '';?>index.php" class="text-light text-decoration-none">Home</a></li>
                <li class="mb-2"><a href="<?php echo $to_root ?? '';?>index.php?page=products" class="text-light text-decoration-none">Produk</a></li>
                <li class="mb-2"><a href="<?php echo $to_root ?? '';?>index.php?page=about" class="text-light text-decoration-none">Tentang Kami</a></li>
                <?php if(!isset($_SESSION['user_id'])): ?>
                  <li class="mb-2"><a href="<?php echo $to_root ?? '';?>index.php?page=login" class="text-light text-decoration-none">Login</a></li>
                  <li><a href="<?php echo $to_root ?? '';?>index.php?page=register" class="text-light text-decoration-none">Daftar</a></li>
                <?php endif; ?>
              </ul>
            </div>
          </div>
        </div>

        <hr class="my-4 border-light opacity-25">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
          <div>&copy; <?php echo date('Y'); ?> Jashub Premium Store. All rights reserved.</div>
          <div class="d-flex gap-3">
            <a href="#" class="link-muted">Kebijakan Privasi</a>
            <a href="#" class="link-muted">Syarat & Ketentuan</a>
          </div>
        </div>
      </div>
    </footer>
    <?php endif; ?>

    <style>
      .footer{
        background: linear-gradient(145deg, #151518, #0c0c0e);
        border-top: 1px solid rgba(255,255,255,.08);
        color: var(--text, #f5f5f5);
        font-size: .95rem;
        box-shadow: 0 -8px 32px rgba(106,45,230,.15);
      }
      .brand-gradient{
        background: linear-gradient(135deg, var(--primary-2, #8a47ff), var(--primary, #6a2de6));
        -webkit-background-clip:text; -webkit-text-fill-color:transparent;
      }
      .footer h5{letter-spacing:.2px}
      .footer a{transition:all .25s ease}
      .footer a:hover{color: var(--primary-2, #8a47ff) !important; text-decoration: underline}
      .social-links a{transition: transform .25s ease, color .25s ease}
      .social-links a:hover{transform: translateY(-2px); color: var(--primary-2, #8a47ff) !important}

      /* Toggle (mobile collapsible headers) */
      .footer-toggle{
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.08);
        padding:.6rem .8rem; border-radius:.8rem; color:#fff;
      }
      .footer-toggle:focus-visible{outline:none; box-shadow: 0 0 0 .2rem rgba(106,45,230,.35)}
      .link-muted{color: #bdbdbd; text-decoration: none}
      .link-muted:hover{color:#fff}

      @media (max-width: 767.98px){
        .footer{ text-align:center }
        .footer .social-links{ justify-content:center }
      }
      @media (prefers-reduced-motion: reduce){
        *{transition:none!important}
      }
    </style>

    <!-- Bootstrap JS (pastikan sudah ada 1x saja di halaman) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      // Optional: auto-expand collapsible di desktop (sudah dihandle via class d-md-block)
      document.addEventListener('DOMContentLoaded', () => {
        // Tooltip sample (tetap aman jika tidak ada elemen)
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
      });
    </script>
  </body>
</html>
