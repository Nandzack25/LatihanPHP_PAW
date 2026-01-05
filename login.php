<?php
include "service/database.php";
session_start();

if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hash_password = hash('sha256', $password);

    $sql = "SELECT * FROM user where username='$username' and password='$hash_password'";
    $result = $db->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;

        header("location:dashboard.php");
    } else {
        echo "<script>alert('Akun GAGAL, Silahkan Coba lagi!');</script>";
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <?php include "layout/header.html"; ?>
    <main>
        <h2>Masuk Akun</h2>
        <form action="login.php" method="POST">
            <input type="text" placeholder="Username" name="username" required/>
            <input type="password" placeholder="Password" name="password" required/>
            <button type="submit" name="login">Login</button>
        </form>
    </main>
    <?php include "layout/footer.html"; ?>
</body>
</html>