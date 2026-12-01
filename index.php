
<?php
// ---------- KONEKSI ----------
$host     = "localhost";
$user     = "root";
$pass     = "";
$database = "ujian_kasih";

$link = mysqli_connect($host, $user, $pass, $database);
if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$daftar_jurusan = ["SIJA", "RPL", "TKJ", "DKV"];
$uploads_dir    = __DIR__ . "/new";

$aksi = $_GET['aksi'] ?? '';
$page = $_GET['page'] ?? 'home';

// ---------- AKSI: SIMPAN (dari proses_simpan.php) ----------
if ($aksi === 'simpan') {

    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        die("Silakan isi form terlebih dahulu!");
    }

    $kode           = $_POST['kode'] ?? '';
    $kompetensi     = $_POST['kompetensi'] ?? '';
    $nis            = $_POST['nis'] ?? '';
    $nama           = $_POST['nama'] ?? '';
    $tahun_angkatan = $_POST['tahun_angkatan'] ?? '';

    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0777, true);
    }

    if (!isset($_FILES['fileToUpload']) || $_FILES['fileToUpload']['error'] != 0) {
        die("Foto belum dipilih atau gagal dikirim!");
    }

    $tmp_name = $_FILES['fileToUpload']['tmp_name'];
    $filefoto = basename($_FILES['fileToUpload']['name']);

    // validasi ekstensi gambar
    $ext = strtolower(pathinfo($filefoto, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        die("File harus berupa gambar (jpg, jpeg, png, gif, webp)!");
    }

    $tujuan = $uploads_dir . "/" . $filefoto;
    if (!move_uploaded_file($tmp_name, $tujuan)) {
        die("Foto gagal diupload!");
    }

    $sql  = "INSERT INTO kasih_sija2 (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
             VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    if (!$stmt) {
        die("Query gagal: " . mysqli_error($link));
    }

    mysqli_stmt_bind_param($stmt, "ssssss", $kode, $kompetensi, $nis, $nama, $tahun_angkatan, $filefoto);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($link);
        header("Location: index.php?page=tambah&pesan=" . urlencode("Data berhasil disimpan!"));
        exit;
    } else {
        die("Data gagal disimpan: " . mysqli_stmt_error($stmt));
    }
}

// ---------- AKSI: HAPUS (dari delete.php) ----------
if ($aksi === 'hapus') {

    $no   = (int) ($_GET['pilno'] ?? 0);
    $stmt = mysqli_prepare($link, "DELETE FROM kasih_sija2 WHERE no = ?");
    mysqli_stmt_bind_param($stmt, "i", $no);

    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Data berhasil dihapus!";
    } else {
        $pesan = "Data gagal dihapus: " . mysqli_error($link);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($link);
    header("Location: index.php?page=admin&pesan=" . urlencode($pesan));
    exit;
}

$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah</title>
    <style>
        .bingkai {
            width: 850px;
            border: 1px solid black;
            margin: 30px auto;
        }
        .banner {
            text-align: center;
            border-bottom: 1px solid black;
            padding: 12px;
            font-weight: bold;
        }
        .isi {
            display: flex;
        }
        .menu-kiri {
            width: 180px;
            padding: 15px;
            border-right: 1px solid black;
            text-align: center;
        }
        .menu-kiri hr {
            margin: 12px 0;
        }
        .konten {
            padding: 15px;
            flex-grow: 1;
            overflow: hidden;
        }
        .pesan {
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #999;
            background: #f3f3f3;
        }
    </style>
</head>
<body>

<div class="bingkai">

    <div class="banner">
        BANNER GAMBAR
    </div>

    <div class="isi">

        <!-- ========== MENU KIRI (kel_kompetensi.php) ========== -->
        <div class="menu-kiri">
            <a href="index.php">Semua Data</a><br>
            <hr>
            <?php
            $sql = "SELECT * FROM kategori_kelompok";
            if ($result = mysqli_query($link, $sql)) {
                while ($row = mysqli_fetch_array($result)) {
                    echo "<a href='index.php?kode=" . urlencode($row[1]) . "'>" . htmlspecialchars($row[2]) . "</a> <br>";
                }
            }
            ?>
            <hr>
            <a href="index.php?page=tambah">Tambah Data</a><br>
            <a href="index.php?page=admin">Kelola Data</a>
        </div>

        <!-- ========== KONTEN ========== -->
        <div class="konten">

            <?php if ($pesan != ""): ?>
                <div class="pesan"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>

            <?php
            // ---------------------------------------------------
            // HALAMAN: FORM TAMBAH (tambah_database.php)
            // ---------------------------------------------------
            if ($page === 'tambah') {
            ?>
                <h2>Form Input Data Siswa</h2>

                <form action="index.php?aksi=simpan" method="POST" enctype="multipart/form-data">

                    Masukkan Kode:
                    <input type="text" name="kode" required>
                    <br><br>

                    Masukkan Kompetensi:
                    <select name="kompetensi" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php foreach ($daftar_jurusan as $item): ?>
                            <option value="<?= $item ?>"><?= $item ?></option>
                        <?php endforeach; ?>
                    </select>
                    <br><br>

                    Masukkan NIS:
                    <input type="text" name="nis" required>
                    <br><br>

                    Masukkan Nama:
                    <input type="text" name="nama" required>
                    <br><br>

                    Masukkan Tahun Angkatan:
                    <input type="text" name="tahun_angkatan" required>
                    <br><br>

                    Pilih Foto:
                    <input type="file" name="fileToUpload" accept="image/*" required>
                    <br><br>

                    <input type="submit" name="submit" value="Simpan Data">

                </form>

            <?php
            // ---------------------------------------------------
            // HALAMAN: KELOLA DATA + DELETE (tampil_modif_database.php)
            // ---------------------------------------------------
            } elseif ($page === 'admin') {

                $result = mysqli_query($link, "SELECT * FROM kasih_sija2");

                if ($result) {
                    if (mysqli_num_rows($result) > 0) {

                        echo "<table border='1' width='100%' cellpadding='5' cellspacing='0'>";
                        echo "<tr>";
                        echo "<th>No</th><th>Kode</th><th>Kompetensi</th><th>Nis</th>";
                        echo "<th>Nama</th><th>Tahun Angkatan</th><th>File</th><th>Aksi</th>";
                        echo "</tr>";

                        while ($row = mysqli_fetch_array($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['no']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['kompetensi']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['tahun_angkatan']) . "</td>";
                            echo "<td><img src='new/" . rawurlencode($row['file_foto']) . "' width='100'></td>";
                            echo "<td><a href='index.php?aksi=hapus&pilno=" . (int) $row['no'] . "' "
                               . "onclick=\"return confirm('Yakin hapus data ini?')\">Delete</a></td>";
                            echo "</tr>";
                        }

                        echo "</table>";

                    } else {
                        echo "Data tidak ditemukan.";
                    }
                } else {
                    echo "Error: " . mysqli_error($link);
                }

            // ---------------------------------------------------
            // HALAMAN: HOME / TAMPIL DATA (tampil_nama.php)
            // ---------------------------------------------------
            } else {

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
                        echo "<th>no</th><th>kode</th><th>kompeten</th><th>nis</th>";
                        echo "<th>nama</th><th>tahunangkatan</th><th>filefoto</th>";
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
                            if ($foto != "" && file_exists($uploads_dir . "/" . $foto)) {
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
            }
            ?>

        </div>

    </div>

</div>

</body>
</html>
<?php mysqli_close($link); ?>