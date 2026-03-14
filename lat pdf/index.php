<?php

include 'Mahasiswa.php';
include 'Matakuliah.php';

$mhs = new Mahasiswa();
$mk1 = new Matakuliah();
$mk2 = new Matakuliah();


$mk1->setData('A11.4308', 'Pemrograman Web');
$mk2->setData('A11.4302', 'Sistem Basis Data');
$mhs->setData('A11.2024.15601', 'fullan', 'Teknik Informatika', [$mk1, $mk2]);


echo "<prev>";
print_r($mhs);
echo "</prev>";

?>