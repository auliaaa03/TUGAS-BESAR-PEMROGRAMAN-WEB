<?php
session_start();

// Baca cookie kalau ada
$username_cookie = isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : "";
$remember_status = $username_cookie != "" ? "checked" : "";

// Jika tombol login ditekan
if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Login sederhana
    if ($username === "admin" && $password === "aulia03") {

        // Buat session login
        $_SESSION['admin'] = $username;

        // Simpan cookie jika Remember Me dicentang
        if (isset($_POST['remember'])) {
            setcookie("remember_user", $username, time() + (7 * 24 * 60 * 60), "/");
        } else {
            setcookie("remember_user", "", time() - 3600, "/");
        }

        header("Location: dashboard.php");
        exit;

    } else {
        echo "<script>alert('Username atau password salah');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>

<style>
    body {
        background:#0d1b2a;
        font-family: Arial;
        margin:0;
        padding:0;
    }
    .box {
        width: 340px;
        background:#1b263b;
        color:white;
        margin:100px auto;
        padding:25px;
        border-radius:10px;
        box-shadow:0 0 10px rgba(0,0,0,0.5);
    }
    input {
        width:100%;
        padding:10px;
        margin-bottom:12px;
        border-radius:6px;
        border:none;
    }
    button {
        width:100%;
        padding:10px;
        background:#415a77;
        border:none;
        color:white;
        font-size:16px;
        cursor:pointer;
        border-radius:6px;
    }
    button:hover {
        background:#557da1;
    }
    label {
        font-size:14px;
    }
</style>

</head>
<body>

<div class="box">
    <h2 style="text-align:center;">Login Admin</h2>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" value="<?= $username_cookie ?>" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>
            <input type="checkbox" name="remember" <?= $remember_status ?>> Remember Me
        </label>

        <button type="submit" name="login">Masuk</button>
    </form>
</div>

</body>
</html>
