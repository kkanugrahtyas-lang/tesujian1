
<?php
$daftar_jurusan = ["SIJA", "RPL", "TKJ", "DKV"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Input Data</title>
</head>
<body>

    <h2>Form Input Data Siswa</h2>

    <form action="proses_simpan.php" method="POST" enctype="multipart/form-data">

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

</body>
</html>