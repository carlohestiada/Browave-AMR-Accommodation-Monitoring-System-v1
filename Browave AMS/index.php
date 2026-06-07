<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>HRAMS Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div style="
height:100vh;
display:flex;
justify-content:center;
align-items:center;
">

    <div class="card" style="width:380px;">

        <h2 class="text-center">
            Browave AMS
        </h2>

        <p class="text-center" style="margin:10px 0 20px;">
            <span class="top-header-subtitle">Accommodation Monitoring System</span>
        </p>

        <?php if(isset($_SESSION['error'])): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login failed',
                    text: <?= json_encode($_SESSION['error']) ?>,
                    confirmButtonColor: '#2563eb'
                });
            </script>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="auth/login.php" method="POST">

            <div class="form-group">
                <input
                    type="text"
                    name="username"
                    placeholder="Username"
                    required>
            </div>

            <div class="form-group">
                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    required>
            </div>

            <button
                class="btn btn-primary"
                name="login"
                style="width:100%;">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>