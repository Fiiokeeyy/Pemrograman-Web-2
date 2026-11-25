<?php
session_start();

// Inisialisasi Session untuk Skor dan Soal jika belum ada
if (!isset($_SESSION['skor'])) {
    $_SESSION['skor'] = 0;
    $_SESSION['soal_ke'] = 1;
}

// Kunci Jawaban
$jawaban_benar = [
    1 => 'A', // Jawaban Soal 1
    2 => 'C', // Jawaban Soal 2
    3 => 'B'  // Jawaban Soal 3
];

// Proses Jawaban ketika tombol ditekan
if (isset($_POST['jawab'])) {
    $nomor_soal = $_SESSION['soal_ke'];
    $jawaban_user = $_POST['jawaban'];

    if ($jawaban_user == $jawaban_benar[$nomor_soal]) {
        $_SESSION['skor'] += 10;
        $pesan = "<p style='color:green;'>Benar! Skor bertambah +10</p>";
    } else {
        $pesan = "<p style='color:red;'>Salah!</p>";
    }

    // Lanjut ke soal berikutnya
    $_SESSION['soal_ke']++;
}

// Proses Reset Kuis
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: kuis_session.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Kuis Session PHP</title></head>
<body style="font-family: Arial, sans-serif; padding: 20px;">
    <h2>Kuis Sederhana dengan Session</h2>
    
    <div style="background: #e9ecef; padding: 10px; width: 300px; border-radius: 5px;">
        <p style="margin:0;">Skor Anda Saat Ini : <b><?= $_SESSION['skor'] ?></b></p>
    </div>
    
    <?php if (isset($pesan)) echo $pesan; ?>
    <hr>

    <?php if ($_SESSION['soal_ke'] == 1) { ?>
        <h3>Soal 1:</h3>
        <p>Apa singkatan dari PHP?</p>
        <form method="post" action="">
            <input type="radio" name="jawaban" value="A" required> A. PHP: Hypertext Preprocessor<br>
            <input type="radio" name="jawaban" value="B"> B. Personal Home Page<br>
            <input type="radio" name="jawaban" value="C"> C. Pre-Hypertext Processor<br><br>
            <input type="submit" name="jawab" value="Jawab">
        </form>

    <?php } elseif ($_SESSION['soal_ke'] == 2) { ?>
        <h3>Soal 2:</h3>
        <p>Fungsi PHP apa yang digunakan untuk memulai sebuah session?</p>
        <form method="post" action="">
            <input type="radio" name="jawaban" value="A" required> A. session_begin()<br>
            <input type="radio" name="jawaban" value="B"> B. start_session()<br>
            <input type="radio" name="jawaban" value="C"> C. session_start()<br><br>
            <input type="submit" name="jawab" value="Jawab">
        </form>

    <?php } elseif ($_SESSION['soal_ke'] == 3) { ?>
        <h3>Soal 3:</h3>
        <p>Dimanakah data session disimpan secara default?</p>
        <form method="post" action="">
            <input type="radio" name="jawaban" value="A" required> A. Di dalam komputer client<br>
            <input type="radio" name="jawaban" value="B"> B. Di dalam Server Web<br>
            <input type="radio" name="jawaban" value="C"> C. Di dalam Database MySQL<br><br>
            <input type="submit" name="jawab" value="Jawab">
        </form>

    <?php } else { ?>
        <h3>Kuis Selesai!</h3>
        <p>Total Skor Akhir Anda adalah: <b><?= $_SESSION['skor'] ?> dari 30</b></p>
        <p><a href="kuis_session.php?reset=1" style="color: blue;">Klik di sini untuk mengulang kuis dari awal</a></p>
    <?php } ?>
</body>
</html>