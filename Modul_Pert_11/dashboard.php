<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h2>Dashboard</h2>
    <br/>
    <!-- cek pesan notifikasi -->
    <?php
    session_start();
    
    // Keamanan tambahan: Cek apakah user sudah login
    if($_SESSION['status'] != "login"){
        header("location:login.php?pesan=belum_login");
    }

    if(isset($_GET['pesan'])){
        if($_GET['pesan'] == "gagal"){
            echo "Login gagal! username dan password salah!";
        }else if($_GET['pesan'] == "logout"){
            echo "Anda telah berhasil logout";
        }else if($_GET['pesan'] == "belum_login"){
            echo "Anda harus login untuk mengakses halaman admin";
        }
    }
    ?>
    <br/>
    <h3> Halaman ini tampil karena anda berhasil login</h3>
    <br/>
    <!-- Tombol Logout -->
    <a href="logout.php">LOGOUT</a>
</body>
</html>