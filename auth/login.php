<?php 
session_start();
require_once __DIR__ . '/../config/config.php';

if (isset($_SESSION['id'])) {
    header("Location: " . BASE_URL . "index.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Halaman Login</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
   <style>
        body {
            background-color: #f0f2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: none;
        }
    </style>
</head>
<body>

   <div class="login-container">
      <div class="card">
         <div class="card-body p-4 p-sm-5">
            <h3 class="card-title text-center mb-4 fw-bold fs-4">Login</h3>

            <?php 
            if(isset($_GET['pesan'])){
               if($_GET['pesan'] == "gagal"){
                     echo '
                     <div class="alert theme-danger alert-dismissible fade show" role="alert"> Username atau password yang Anda masukkan salah.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                     ';
               }
            }
            ?>
            
            <form action="login_proses.php" method="POST">
                <div class="mb-3">
                    <label for="nameInput" class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan nama user" required>
                </div>
                
                <div class="mb-3">
                    <label for="passwordInput" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="passwordInput" placeholder="Masukkan password" required>
                </div>
                
                <div class="d-grid">
                    <button class="btn-solid theme-primary" type="submit">Login</button>
                </div>
            </form>
            
         </div>
      </div>
   </div>

   <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>