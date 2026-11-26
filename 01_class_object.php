<?php

class Kendaraan {

    public $merk;
    public $warna;
    public $tahun;

    public function tampilkanInformasi() {
        echo "=== INFORMASI KENDARAAN ===\n";
        echo "Merk Kendaraan : " . $this->merk . "\n";
        echo "Warna          : " . $this->warna . "\n";
        echo "Tahun          : " . $this->tahun . "\n";
    }
}

$kendaraan1 = new Kendaraan();

$kendaraan1->merk = "Honda";
$kendaraan1->warna = "Hitam";
$kendaraan1->tahun = 2024;

$kendaraan1->tampilkanInformasi();

?>