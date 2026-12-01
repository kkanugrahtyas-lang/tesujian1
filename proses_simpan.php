<?php

$conn = mysqli_connect("localhost", "root", "", "ujian_kasih");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Silakan isi form terlebih dahulu!");
}

$kode = $_POST['kode'];
$kompetensi = $_POST['kompetensi'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$tahun_angkatan = $_POST['tahun_angkatan'];

$uploads_dir = __DIR__ . "/new";

if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0777, true);
}


if (!isset($_FILES['fileToUpload']) || $_FILES['fileToUpload']['error'] != 0) {
    die("Foto belum dipilih atau gagal dikirim!");
}
$tmp_name = $_FILES['fileToUpload']['tmp_name'];
$filefoto = basename($_FILES['fileToUpload']['name']);


$tujuan = $uploads_dir . "/" . $filefoto;

if (!move_uploaded_file($tmp_name, $tujuan)) {
    die("Foto gagal diupload!");
}

$sql = "INSERT INTO kasih_sija2
(kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($conn));
}


mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $kode,
    $kompetensi,
    $nis,
    $nama,
    $tahun_angkatan,
    $filefoto
);


if (mysqli_stmt_execute($stmt)) {
    echo "Data berhasil disimpan!";
    echo "<br><a href='tambah_database.php'>Tambah Data Lagi</a>";
} else {
    echo "Data gagal disimpan: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>