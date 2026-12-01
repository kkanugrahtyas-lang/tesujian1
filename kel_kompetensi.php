<?php

$link = mysqli_connect("localhost", "root", "", "ujian_kasih") ;

$sql = "SELECT * FROM kategori_kelompok" ;

if ($result = mysqli_query($link, $sql)) {

        while ($row = mysqli_fetch_array($result)) {
            echo "<a href='?kode=" . $row[1] . "'>" . $row[2] . "</a> <br>" ;
        }
    }
?>