<?php
require 'koneksi.php';
$message = "";

if(isset($_POST['submit'])){
    echo '<pre>';
    print_r($_FILES);
    echo '</pre>';

    $nama_file = $_FILES['images']['name'];
    $lokasi_tmp = $_FILES['images']['tmp_name'];
    $tujuan = './img/' . $nama_file;

    if(isset($_FILES['images']) && $_FILES['images']['error'] === UPLOAD_ERR_OK){
        $images = time() . '_' . basename($_FILES['images']['name']);
        $source = $_FILES['images']['tmp_name'];
        $folder = 'img/' . $images;

        $name = $_POST['name'];
        $role = $_POST['role'];
        $badge = $_POST['badge'];
        $about = $_POST['about'];

        if (!is_dir('img')) {
            mkdir('img', 0755, true);
        }

        if ($_FILES['images']['error'] !== 0) {
            echo "Upload error code: " . $_FILES['images']['error'];
        }        

        if(move_uploaded_file($source, $folder)){
            $query = "INSERT INTO data_card (name, role, badge, about, images) 
                    VALUES ('$name', '$role', '$badge', '$about', '$images')"; 
            $tambah = mysqli_query($conn, $query);

            if(!$tambah){
                $message = "error";
            } else {
                $message = "success";
            }
        } else {
            $message = "upload_error";
        }
    } else {
        $message = "upload_missing";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Data | PRVTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="preload" as="video" href="./video/Pink Ribbon Virtual Trucking Company 3rd Anniversary - Mariam Media.mp4" type="video/mp4">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="./img/pinkribbon (1).png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <?php if ($message == "success"): ?>
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil ditambahkan!',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'data.php';
            }
        });
        </script>
        <?php elseif ($message == "error"): ?>
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Data gagal disimpan!'
        });
        </script>
        <?php elseif ($message == "upload_error"): ?>
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Upload Gagal',
            text: 'File gagal diunggah ke server.'
        });
        </script>
        <?php elseif ($message == "upload_missing"): ?>
        <script>
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada File',
            text: 'Silakan unggah gambar terlebih dahulu.'
        });
        </script>
    <?php endif; ?>

    <nav class="navbar navbar-expand-lg navbar-light navbar-custom scrolled fixed-top">
        <div class="container">
            <a class="navbar-brand" href="logout.php">
                <img src="./img/pinkribbon (1).png" alt="Pink Ribbon Logo" height="40"
                    class="d-inline-block align-top me-2">
                PRVTC
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="apply.html">Apply</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="potm.html">Picture Of The Month</a>
                    </li>
                </ul>
                <a href="https://discord.gg/prvtc" class="button" target="_blank" rel="noopener noreferrer">
                <button type="button" class="button">
                    <div class="button-top">Our Discord</div>
                    <div class="button-bottom"></div>
                    <div class="button-base"></div>
                </button>   
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br><br>
        <h2 class="text-center mb-4">Add Data PRVTC</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" style="font-weight: bold;" class="form-label">Username</label>
                        <input type="text" name="name" class="form-control" id="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" style="font-weight: bold;" class="form-label">Role</label>
                        <input type="text" name="role" class="form-control" id="role" placeholder="Example: Owner / RM / EM / etc" required>
                    </div>

                    <div class="mb-3">
                        <label for="badge" style="font-weight: bold;" class="form-label">Badge</label>
                        <input type="text" name="badge" class="form-control" id="badge" placeholder="Example: CEO / Media / Driver / etc" required>
                    </div>

                    <div class="mb-3">
                        <label for="about" style="font-weight: bold;" class="form-label">About</label>
                        <textarea name="about" class="form-control" id="about" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="images" style="font-weight: bold;" class="form-label">Images</label>
                        <input type="file" name="images" class="form-control" id="images" accept="image/*" required>
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary w-100">Save</button>
                </form>
            </div>
        </div>
    </div>

    <footer class="text-center py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h1 class="fw-bold">PINK RIBBON VTC</h1>
                </div>
    
                <div class="col-md-4 mb-4">
                    <h4 class="fw-bold text-uppercase">Information</h4>
                    <ul class="fs-6 list-unstyled small">
                        <li><a href="imprint.html" class="text-dark">Imprint</a></li>
                        <li><a href="privacy.html" class="text-dark">Privacy Policy</a></li>
                        <li><a href="anniversary.html" class="text-dark">Anniversary</a></li>
                        <li><a href="data.php" class="text-dark">Data</a></li>
                    </ul>
                </div>
    
                <div class="col-md-4 mb-4">
                    <h4 class="fw-bold text-uppercase">Other Links</h4>
                    <ul class="fs-6 list-unstyled small">
                        <li><a href="index.php" class="text-dark">Home</a></li>
                        <li><a href="apply.html" class="text-dark">Apply</a></li>
                        <li><a href="contact.html" class="text-dark">Contact</a></li>
                        <li><a href="potm.html" class="text-dark">Picture Of The Month</a></li>
                    </ul>
                </div>
            </div>
            <div class="text-center pt-3 border-top border-secondary mt-4">
                <small class="fs-6 text-dark text-secondary">&copy; 2025 Pink Ribbon Virtual Trucking Company. All rights
                    reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>