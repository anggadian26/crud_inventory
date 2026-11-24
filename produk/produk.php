<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
session_start();
if (empty($_SESSION['id']) OR empty($_SESSION['username'])) {
   header("Location: " . BASE_URL . "auth/login.php");
   exit();
} else {
   $query = mysqli_query($koneksi, "SELECT A.*, B.nama_kategori, C.nama_brand, D.name
      FROM produk A 
      INNER JOIN kategori B ON B.id = A.id_kategori 
      INNER JOIN brand C ON C.id = A.id_brand
      LEFT JOIN users D ON D.id = A.update_by 
      ORDER BY A.id DESC");
}
// active sidebar
$activePage = 'produk';

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Data Produk</title>
   <!-- Bootstrap 5.3 CSS & Icons -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body>
   <div class="d-flex">
      <?php include __DIR__ . '/../includes/sidebar.php' ?>

      <main class="flex-grow-1 p-4">
         <div class="mb-4">
            <h2 class="fw-bold mb-1">Data Produk</h2>
            <p class="text-muted mb-0">Kelola daftar produk</p>
         </div>

         <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-end align-items-center">
               <a href="tambah-produk.php" class="btn btn-primary">
                  <i class="bi bi-plus-lg me-1"></i> Tambah Produk
               </a>
            </div>

            <div class="card-body">
               <div class="table-responsive">
                  <table class="table table-bordered align-middle mb-0">
                     <thead class="table-light">
                        <tr>
                           <th style="width: 60px;" class="text-center">No</th>
                           <th>Kode</th>
                           <th>Nama</th>
                           <th>Kategori</th>
                           <th>Brand</th>
                           <th>Stok</th>
                           <th style="width: 150px;" class="text-center">Aksi</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php if(mysqli_num_rows($query) > 0) { ?>
                        <?php $no = 1;?>
                        <?php while ($row = mysqli_fetch_array($query) ) {?>
                        <tr>
                           <td class="text-center"><?= $no++ ?></td>
                           <td class="fw-medium"><?= $row['kode_produk'] ?></td>
                           <td><?= $row['nama_produk'] ?></td>
                           <td><?= $row['nama_kategori'] ?></td>
                           <td><?= $row['nama_brand'] ?></td>
                           <td><?= $row['stok'] ?></td>
                           <td class="text-center">
                              <a href="edit-kategori.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                                 <i class="bi bi-pencil-square"></i>
                              </a>
                              <a href="hapus-kategori.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                 <i class="bi bi-trash"></i>
                              </a>
                           </td>
                        </tr>
                        <?php 
                        }
                        }
                        ?>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </main>
   </div>


   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>