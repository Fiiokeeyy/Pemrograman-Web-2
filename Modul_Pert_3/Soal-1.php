<html>
<head>
<title> Soal 1 - Diskon dengan Switch Case</title>
</head>
<body>
<form method="post" action="" >
Jumlah Pembelian :
<input type=text name=input1><br><br>
<input type=submit value="Tentukan Diskon">
</form>
<?php
if (isset($_POST['input1']))
{
    $totalbeli = intval($_POST['input1']);
    $pot = 0;

    // Menggunakan switch(true) untuk menggantikan if..elseif
    switch(true) {
        case ($totalbeli >= 200000):
            $pot = 0.1;
            break;
        case ($totalbeli >= 100000):
            $pot = 0.05;
            break;
        default:
            $pot = 0.01;
            break;
    }

    $pot = $pot * $totalbeli;
    printf("Jumlah Pembelian = %s <br>", $totalbeli);
    printf("Diskon = %s <br>", $pot);
    printf("Pembayaran = %s <br>", $totalbeli - $pot);
}
?>
</body>
</html>