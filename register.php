<?php
include "service/database.php";
session_start();

if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
}

if (isset($_POST["register"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $hash_password = hash('sha256', $password);

    try {
        $sql = "INSERT INTO user (username, password) VALUES ('$username','$hash_password')";

        if ($db->query($sql)) {
            echo "<script>alert('User Baru berhasil ditambahkan!');</script>";
        } else {
            echo "<script>alert('User Baru GAGAL, Silahkan Coba lagi!');</script>";
        }
    } catch (mysqli_sql_exception) {
        echo "<script>alert('User Sudah Ada, Silahkan Ganti yang lain!');</script>";
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <?php include "layout/header.html"; ?>
    <main>
        <h2>Daftar Akun Baru</h2>
        <form action="register.php" method="POST">
            <input type="text" placeholder="Username" name="username" required/>
            <input type="password" placeholder="Password" name="password" required/>
            <button type="submit" name="register">Register</button>
        </form>
    </main>
    <?php include "layout/footer.html"; ?>
</body>
</html>