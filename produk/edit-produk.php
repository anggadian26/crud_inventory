<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

session_start();
if (empty($_SESSION['id']) OR empty($_SESSION['username'])) {
   header("Location: " . BASE_URL . "auth/login.php");
   exit();
} else {
   $queryKategori = mysqli_query($koneksi, "SELECT id, nama_kategori FROM kategori");
   $queryBrand = mysqli_query($koneksi, "SELECT id, nama_brand FROM brand");

   $id = $_GET['id'];
   $produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = '$id'");
   $data = mysqli_fetch_array($produk);

}
// active sidebar
$activePage = 'produk';

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Data Produk - Edit</title>
   <!-- Bootstrap 5.3 CSS & Icons -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body>
   <div class="d-flex">
      <?php include __DIR__ . '/../includes/sidebar.php' ?>

      <main class="flex-grow-1 p-4">
         <div class="mb-4">
            <h2 class="fw-bold mb-1">Tambah Produk</h2>
         </div>

         <div class="card shadow-sm border-0">

            <div class="card-body">
               <form action="prosesEditProduk.php" method="post">
                  <div class="mb-3">
                     <label for="exampleInputEmail1" class="form-label">Kode Produk</label>
                     <input type="text" name="kode_produk" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" style="text-transform: uppercase;"
                        value="<?= $data['kode_produk'] ?>">
                  </div>
                  <div class="mb-3">
                     <label for="exampleInputEmail1" class="form-label">Nama Produk</label>
                     <input type="text" name="nama_produk" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" value="<?= $data['nama_produk'] ?>">
                  </div>
                  <div class="mb-3">
                     <label for="id_kategori" class="form-label">Kategori</label>
                     <select class="form-select" name="id_kategori" id="id_kategori" required>
                        <option value="" disabled>- Pilih Kategori -</option>
                        <?php while ($kategori = mysqli_fetch_assoc($queryKategori)): ?>
                           <option value="<?= $kategori['id']; ?>" <?= ($kategori['id'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                              <?= htmlspecialchars($kategori['nama_kategori']); ?>
                           </option>
                        <?php endwhile; ?>
                     </select>
                  </div>
                  <div class="mb-3">
                     <label for="exampleInputEmail1" class="form-label">Brand</label>
                     <select class="form-select" name="id_brand" aria-label="Default select example">
                        <option selected>- Pilih Brand -</option>
                        <?php while ($brand = mysqli_fetch_assoc($queryBrand)): ?>
                           <option value="<?= $brand['id'] ?>" <?= ($brand['id'] == $data['id_brand']) ? 'selected' : ''; ?>><?= $brand['nama_brand'] ?></option>
                        <?php endwhile; ?>
                     </select>
                  </div>
                  <div class="mb-3">
                     <label for="exampleInputEmail1" class="form-label">Stok</label>
                     <input type="number" name="stok" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" value="<?= $data['stok'] ?>">
                  </div>
                  <input type="hidden" name="id" value="<?= $data['id'] ?>">
                  <button type="submit" class="btn btn-primary">Simpan</button>
               </form>
            </div>
         </div>
      </main>
   </div>


   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>