<?php


$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_kasih";

$link = mysqli_connect($host, $user, $pass, $database);

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_GET['kode']) && $_GET['kode'] != "") {

    $kode = mysqli_real_escape_string($link, $_GET['kode']);

    $bacatab = "SELECT * FROM kasih_sija2 WHERE kode = '$kode'";

} else {

    $bacatab = "SELECT * FROM kasih_sija2";

}

$result = mysqli_query($link, $bacatab);

if ($result) {

    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1' width='100%' cellpadding='5' cellspacing='0'>";

        echo "<tr>";
        echo "<th>no</th>";
        echo "<th>kode</th>";
        echo "<th>kompeten</th>";
        echo "<th>nis</th>";
        echo "<th>nama</th>";
        echo "<th>tahunangkatan</th>";
        echo "<th>filefoto</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_array($result)) {

            echo "<tr>";

            echo "<td>" . htmlspecialchars($row['no']) . "</td>";
            echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
            echo "<td>" . htmlspecialchars($row['kompetensi']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['tahun_angkatan']) . "</td>";

        
            $foto = basename($row['file_foto']);

            echo "<td>";

        
            if ($foto != "" && file_exists(__DIR__ . "/new/" . $foto)) {

                echo "<img src='new/" . rawurlencode($foto) . "' width='100' height='100'>";

            } else {

                echo "Foto tidak ditemukan!";

            }

            echo "</td>";

            echo "</tr>";
        }

        echo "</table>";

        mysqli_free_result($result);

    } else {

        echo "Data tidak ditemukan.";

    }

} else {

    echo "ERROR: " . mysqli_error($link);

}

mysqli_close($link);

?>