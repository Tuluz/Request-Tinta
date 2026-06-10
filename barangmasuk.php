<?php

include 'service/config.php';

$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$type_barang = $_POST['type_barang'];
$jumlah      = $_POST['jumlah'];
$no_po       = $_POST['no_po'];

/* Simpan ke tabel barang_masuk */

$sql = "INSERT INTO barang_masuk
(
    kode_barang,
    nama_barang,
    type_barang,
    jumlah,
    no_po
)
VALUES
(
    '$kode_barang',
    '$nama_barang',
    '$type_barang',
    '$jumlah',
    '$no_po'
)";

mysqli_query($conn, $sql);

/* Update stok barang */

$cek = mysqli_query(
    $conn,
    "SELECT * FROM barang WHERE kode_barang='$kode_barang'"
);

if(mysqli_num_rows($cek) > 0){

    mysqli_query(
        $conn,
        "UPDATE barang
         SET stok = stok + $jumlah
         WHERE kode_barang='$kode_barang'"
    );

}else{

    mysqli_query(
        $conn,
        "INSERT INTO barang
        (
            kode_barang,
            nama_barang,
            type_barang,
            stok
        )
        VALUES
        (
            '$kode_barang',
            '$nama_barang',
            '$type_barang',
            '$jumlah'
        )"
    );
}

echo "
<script>
alert('Barang Masuk Berhasil Disimpan');
window.location='barang_masuk.php';
</script>
";

?>

