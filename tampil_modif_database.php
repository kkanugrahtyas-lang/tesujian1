<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_kasih";

$link = mysqli_connect($host, $user, $pass, $database);

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT * FROM kasih_sija2";

$result = mysqli_query($link, $sql);

if ($result) {

    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>No</th>";
        echo "<th>Kode</th>";
        echo "<th>Kompetensi</th>";
        echo "<th>Nis</th>";
        echo "<th>Nama</th>";
        echo "<th>Tahun Angkatan</th>";
        echo "<th>File</th>";
        echo "<th>Aksi</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_array($result)) {

            echo "<tr>";
            echo "<td>" . $row['no'] . "</td>";
            echo "<td>" . $row['kode'] . "</td>";
            echo "<td>" . $row['kompetensi'] . "</td>";
            echo "<td>" . $row['nis'] . "</td>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td>" . $row['tahun_angkatan'] . "</td>";

            $foto = $row['file_foto'];

           echo "<td>";
           echo "<img src='new/" . rawurlencode($foto) . "' width='100'>";
           echo "</td>";
            echo "<td><a href='delete.php?pilno=" . $row['no'] . "'>Delete</a></td>";

            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "Data tidak ditemukan.";
    }

} else {
    echo "Error: " . mysqli_error($link);
}

mysqli_close($link);
?>