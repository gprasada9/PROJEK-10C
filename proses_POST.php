<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
</head>
<body>

<h2>Data yang Dikirim dengan Metode POST</h2>

<?php

echo "NIM : " . $_POST['nim'] . "<br>";
echo "Nama : " . $_POST['nama'] . "<br>";
echo "Tempat Lahir : " . $_POST['tempat_lahir'] . "<br>";
echo "Tanggal Lahir : " . $_POST['tanggal_lahir'] . "<br>";
echo "No HP : " . $_POST['nohp'] . "<br>";
echo "Umur : " . $_POST['umur'] . "<br>";
echo "Alamat : " . $_POST['alamat'] . "<br>";

echo "Kota : " . $_POST['kota'] . "<br>";
echo "Jenis Kelamin : " . $_POST['jk'] . "<br>";
echo "Status : " . $_POST['status'] . "<br>";

/* Hobi */
if (!empty($_POST['hobi'])) {
    echo "Hobi : " . implode(", ", $_POST['hobi']) . "<br>";
} else {
    echo "Hobi : Tidak memilih<br>";
}

echo "Email : " . $_POST['email'] . "<br>";

?>

</body>
</html>