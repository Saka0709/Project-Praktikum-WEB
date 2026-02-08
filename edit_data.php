<?php 
require 'koneksi.php';

$message = ''; 

$id = $_GET['id'];
$datas = mysqli_query($conn, "SELECT * FROM data_card WHERE id = '$id'");
$row = mysqli_fetch_array($datas);

$images = $row['images'];
$name = $row['name'];
$role = $row['role'];
$badge = $row['badge'];
$about = $row['about'];

if (isset($_POST['submit'])) {
    $gambarlama = $_POST['gambarlama'];
    $gambarBaru = $gambarlama;

    $nama_file = $_FILES['images']['name'];
    $lokasi_tmp = $_FILES['images']['tmp_name'];
    $tujuan = './img/' . $nama_file;

    if ($_FILES['gambar']['error'] === 0) {
        $gambarBaru = $_FILES['gambar']['name'];
        $source = $_FILES['gambar']['tmp_name'];
        $folder = 'img/' . $gambarBaru;
        move_uploaded_file($source, $folder);
    }

    $name = $_POST['name'];
    $role = $_POST['role'];
    $badge = $_POST['badge'];
    $about = $_POST['about'];

    $query = "UPDATE data_card SET images='$gambarBaru', name='$name', role='$role', badge='$badge', about='$about' WHERE id = '$id'";
    $edit = mysqli_query($conn, $query);

    if (!$edit) {
        $message = 'error';
    } else {
        $message = 'success';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data | PRVTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="preload" as="video" href="./video/Pink Ribbon Virtual Trucking Company 3rd Anniversary - Mariam Media.mp4" type="video/mp4">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="./img/pinkribbon (1).png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <?php if ($message == 'success'): ?>
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data berhasil diubah!',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = 'data.php';
    });
    </script>
    <?php elseif ($message == 'error'): ?>
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Terjadi kesalahan saat menyimpan data.'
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

    <div class="container my-5">
        <h2 class="text-center mb-4">Edit Data</h2>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <form method="post" enctype="multipart/form-data" class="border p-4 rounded shadow-sm bg-white">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Role</label>
                        <input type="text" name="role" class="form-control" id="role" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Images</label>
                        <img src="img/<?= htmlspecialchars($images); ?>" alt="Gambar lama" width="120" class="img-thumbnail mb-2">
                        <input type="hidden" name="gambarlama" value="<?= htmlspecialchars($images); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label fw-semibold">Ganti Gambar</label>
                        <input type="file" name="gambar" class="form-control" id="gambar" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="badge" class="form-label fw-semibold">Badge</label>
                        <input type="text" name="badge" class="form-control" id="badge" required>
                    </div>
                    <div class="mb-3">
                        <label for="about" class="form-label fw-semibold">About</label>
                        <textarea class="form-control" name="about" id="about" rows="3" required></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="submit" class="btn btn-primary">Save</button>
                    </div>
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