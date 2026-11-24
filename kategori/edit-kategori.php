<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
session_start();
if (empty($_SESSION['id']) OR empty($_SESSION['username'])) {
   header("Location: " . BASE_URL . "auth/login.php");
   exit();
} else {
   $id = $_GET['id'];
   $query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id = '$id'");
   $data = mysqli_fetch_array($query);
}
// active sidebar
$activePage = 'kategori';

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Data Kategori - Edit</title>
   <!-- Bootstrap 5.3 CSS & Icons -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body>
   <div class="d-flex">
      <?php include __DIR__ . '/../includes/sidebar.php' ?>

      <main class="flex-grow-1 p-4">
         <div class="mb-4">
            <h2 class="fw-bold mb-1">Edit Kategori</h2>
         </div>

         <div class="card shadow-sm border-0">

            <div class="card-body">
               <form action="prosesEditKategori.php" method="post">
                  <div class="mb-3">
                     <label for="exampleInputEmail1" class="form-label">Nama Kategori</label>
                     <input type="text" name="nama_kategori" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?= $data['nama_kategori'] ?>">
                  </div>
                  <div class="mb-3">
                     <label for="exampleFormControlTextarea1" class="form-label">Deskripsi</label>
                     <textarea class="form-control" name="deskripsi" id="exampleFormControlTextarea1" rows="3"><?= $data['deskripsi'] ?></textarea>
                  </div>
                  <input type="hidden" name="id" value="<?= $data['id'] ?>">
                  <button type="submit" class="btn btn-warning">Simpan</button>
               </form>
            </div>
         </div>
      </main>
   </div>


   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>