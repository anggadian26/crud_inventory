<?php
include_once __DIR__ . "/../config/config.php";
?>

<!-- sidebar.php -->
<div class="offcanvas-lg offcanvas-start bg-dark text-white p-3" tabindex="-1" id="sidebarMenu"
   style="width: 260px; min-height: 100vh;">
   <div class="offcanvas-header d-lg-none">
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
         data-bs-target="#sidebarMenu"></button>
   </div>

   <div class="offcanvas-body d-flex flex-column p-0">
      <a href="<?= BASE_URL; ?>index.php" class="d-none d-lg-flex align-items-center mb-3 text-white text-decoration-none">
         <span class="fs-4 fw-bold">Inventory</span>
      </a>
      <hr class="d-none d-lg-block">

      <ul class="nav nav-pills flex-column mb-auto gap-1" id="nav-links">
         <li class="nav-item">
            <a href="<?= BASE_URL; ?>index.php" class="nav-link text-white <?= ($activePage == 'index') ? 'active' : ''; ?>" data-page="dashboard">
               <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
         </li>
         <li>
            <a href="<?= BASE_URL; ?>produk/produk.php" class="nav-link text-white <?= ($activePage == 'produk') ? 'active' : ''; ?>" data-page="produk">
               <i class="bi bi-box-seam me-2"></i> Fitur Produk
            </a>
         </li>
         <li>
            <a href="<?= BASE_URL; ?>kategori/kategori.php" class="nav-link text-white <?= ($activePage == 'kategori') ? 'active' : ''; ?>" data-page="kategori">
               <i class="bi bi-box-seam me-2"></i> Data Kategori
            </a>
         </li>
         <li>
            <a href="<?= BASE_URL; ?>brand/brand.php" class="nav-link text-white <?= ($activePage == 'brand') ? 'active' : ''; ?>" data-page="brand">
               <i class="bi bi-box-seam me-2"></i> Data Brand
            </a>
         </li>
         <li>
            <a href="<?= BASE_URL; ?>laporan/laporan.php" class="nav-link text-white <?= ($activePage == 'laporan') ? 'active' : ''; ?>" data-page="laporan">
               <i class="bi bi-file-earmark-bar-graph me-2"></i> Fitur Laporan
            </a>
         </li>
      </ul>
   </div>
</div>