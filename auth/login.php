<?php
session_start();
if (isset($_SESSION['login'])) {
    header("location:../index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="login-box">
    <div style="text-align: center; margin-bottom: 20px;">
        <img src="../assets/logo.png" alt="Logo" style="width: 100px; height: auto;">
    </div>
    <h2>Login Sistem</h2>

    <?php if(isset($_GET['error'])){ ?>
        <p style="color:red">Username atau Password salah!</p>
    <?php } ?>

    <form action="proses_login.php" method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
