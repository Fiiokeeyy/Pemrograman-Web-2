<?php
session_start();

if (isset($_POST['Login'])) {
    $user1 = $_POST['user'];
    $pass1 = $_POST['pass'];

    // Cek login sederhana (Username: rahadian, Password: 123)
    if ($user1 == "rahadian" && $pass1 == "123") {
        // Membuat session
        $_SESSION['login'] = $user1;
        
        echo "<h1>Anda berhasil LOGIN</h1>";
        echo "<h2>Klik <a href='session2.php'>di sini (session2.php)</a> untuk menuju ke halaman pemeriksaan session</h2>";
    } else {
        echo "<h3 style='color:red;'>Login Gagal!</h3>";
    }
} else {
?>
<html>
<head>
    <title>Login here...</title>
</head>
<body>
    <form action="" method="post">
        <h2>Login Here...</h2>
        Username: <input type="text" name="user" required><br><br>
        Password: <input type="password" name="pass" required><br><br>
        <input type="submit" name="Login" value="Log In">
    </form>
</body>
</html>
<?php 
} 
?>