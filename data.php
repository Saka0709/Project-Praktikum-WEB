<?php
require 'koneksi.php';
require 'session_check.php';

function getImageById($id) {
    switch ($id) {
        case 1: return './img/rl1000.png';
        case 2: return './img/senchou.jpg';
        case 3: return './img/arcadia.png';
        case 4: return './img/joss.jpg';
        case 5: return './img/z2_Driver_Saka0709.png';
        default: return './img/default.png'; 
    }
}

$datas = mysqli_query($conn,"SELECT * FROM data_card");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data | PRVTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="./img/pinkribbon (1).png">
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <?php if (isset($_GET['status'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let status = "<?= $_GET['status'] ?>";
            
            let messageConfig = {
                sukses: {
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data berhasil dihapus!'
                },
                gagal: {
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menghapus data.'
                },
                invalid: {
                    icon: 'warning',
                    title: 'Oops!',
                    text: 'Permintaan tidak valid.'
                }
            };

            if (status in messageConfig) {
                Swal.fire(messageConfig[status]).then(() => {
                    const url = new URL(window.location.href);
                    url.searchParams.delete('status');
                    window.history.replaceState({}, document.title, url.toString());
                });
            }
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

    <div class="dc-container"><br><br><br><br>
        <h1 class="dc-title">Data Card</h1>
        
        <div class="dc-action-bar">
            <a href="tambah_data.php" style="text-decoration: none;" class="dc-btn dc-btn-primary">Add Data</a>
        </div>
        
        <table class="dc-table">
        <thead>
                <tr>
                    <th>No.</th>
                    <th>Image</th> 
                    <th>Name</th>
                    <th>Role</th>
                    <th>Badge</th>
                    <th>About</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            foreach($datas as $data){
            ?>
            <tr>
                <td><?=$no++?></td>
                <td>
                    <img src="<?= getImageById($data['id']) ?>" width="60" height="60" style="object-fit: cover; border-radius: 50%;" alt="Images">
                </td> 
                <td><?= htmlspecialchars($data['name']) ?></td>
                <td><span class="dc-badge dc-badge-success"><?= htmlspecialchars($data['role']) ?></span></td>
                <td><?= htmlspecialchars($data['badge']) ?></td>
                <td><?= htmlspecialchars($data['about']) ?></td>
                <td class="dc-action-cell">
                    <a href="edit_data.php?id=<?= $data['id'] ?>" style="text-decoration: none;" class="dc-btn dc-btn-edit">Edit</a>
                    <form action="hapus_data.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">
                        <button type="submit" class="btn btn-danger dc-btn dc-btn-delete">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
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