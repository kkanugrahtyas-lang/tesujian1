<?php

$conn = mysqli_connect("localhost", "root", "", "ujian_kasih");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// $no = $_GET['pilno'];

$hapus = "DELETE FROM kasih_sija2 WHERE no= '$_GET[pilno]' ";

if (mysqli_query($conn, $hapus)) {

    echo "Data berhasil dihapus!";

} else {

    echo "Data gagal dihapus: " . mysqli_error($conn);

}

mysqli_close($conn);

?>