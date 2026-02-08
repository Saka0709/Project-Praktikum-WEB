<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM login WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['username'] = $data['username'];
        $_SESSION['status'] = $data['status'];
        $redirect = ($data['status'] === 'admin') ? 'data.php' : 'index.php';
        header("Location: login.php?login=success&redirect=" . urlencode($redirect));
        exit;
    } else {
        $msg = "Login gagal! Username atau password salah.";
        header("Location: login.php?login=error&msg=" . urlencode($msg));
        exit;
    }
}

if (isset($_SESSION['username'], $_SESSION['status']) && (!isset($_GET['login']) || $_GET['login'] !== 'success')) {
    $redirect = ($_SESSION['status'] === 'admin') ? 'data.php' : 'index.php';
    header("Location: $redirect");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PRVTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="./img/pinkribbon (1).png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <?php if (isset($_GET['login']) && $_GET['login'] === 'success' && isset($_GET['redirect'])): ?>
        <script>
            Swal.fire({
                icon: "success",
                title: "Login Berhasil!",
                text: "Mengarahkan ke halaman...",
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = <?= json_encode($_GET['redirect']) ?>;
            });

            if (window.history.replaceState) {
                const url = new URL(window.location);
                url.searchParams.delete("login");
                url.searchParams.delete("redirect");
                window.history.replaceState(null, "", url.toString());
            }
        </script>
    <?php elseif (isset($_GET['login']) && $_GET['login'] === 'error' && isset($_GET['msg'])): ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Login Gagal",
                text: <?= json_encode($_GET['msg']) ?>,
                confirmButtonText: "Coba Lagi"
            });

            if (window.history.replaceState) {
                const url = new URL(window.location);
                url.searchParams.delete("login");
                url.searchParams.delete("msg");
                window.history.replaceState(null, "", url.toString());
            }
        </script>
    <?php endif; ?>

    <div class="container">
        <div class="login-container">
            <div class="login-header">
                <h2>Welcome Back</h2>
                <p class="text-muted">Please Login to your Account</p>
            </div>
            
            <form action="login.php" method="POST">
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                            </svg>
                        </span>
                        <input type="text" class="form-control" name="username" placeholder="Username"
                        value="<?= isset($_POST['username']) && $_GET['login'] !== 'error' ? htmlspecialchars($_POST['username']) : '' ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                            </svg>
                        </span>
                        <input type="password" class="form-control" name="password" placeholder="Password" value="" required>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                
                <button type="submit" class="btn btn-login w-100">Login</button>
            </form>
        </div>
    </div>
</body>
</html>