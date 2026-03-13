<?php
include "Mahasiswa.php";
include "MahasiswaTransfer.php";
include "MataKuliah.php";

$makul_1 = new MataKuliah();
$makul_2 = new MataKuliah();

$daftar_nilai = [
    "1" => ["sks" => 2, "nilai" => "A"],
    "2" => ["sks" => 3, "nilai" => "B"],
    "3" => ["sks" => 2, "nilai" => "C"],
];

$mahasiswa_1 = new MahasiswaTransfer($daftar_nilai);

$makul_1->setData("A11.4309", "Basis Data");
$makul_2->setData("A11.4310", "Rekayasa Perangkat Lunak");

$mahasiswa_1->setData("A11.2024.17980", "Leon S. Kennedy", [$makul_1, $makul_2], "1998-05-18");

echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";