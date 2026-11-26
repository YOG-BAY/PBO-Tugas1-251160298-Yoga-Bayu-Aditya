<?php

// Parent Class
class Kendaraan {

    public $merk;
    public $warna;

    public function __construct($merk, $warna) {
        $this->merk = $merk;
        $this->warna = $warna;
    }

    public function tampilkanInformasi() {
        echo "Merk Kendaraan  : " . $this->merk . "\n";
        echo "Warna Kendaraan : " . $this->warna . "\n";
    }
}

// Child Class
class Mobil extends Kendaraan {

    public $jumlahPintu;

    public function __construct($merk, $warna, $jumlahPintu) {

        // Memanggil constructor Parent Class
        parent::__construct($merk, $warna);

        $this->jumlahPintu = $jumlahPintu;
    }

    public function tampilkanDetailMobil() {
        echo "=== INFORMASI MOBIL ===\n";

        // Memanggil method dari Parent Class
        $this->tampilkanInformasi();

        echo "Jumlah Pintu    : " . $this->jumlahPintu . "\n";
    }
}

// Membuat objek dari Child Class
$mobil1 = new Mobil("Toyota", "Putih", 4);

// Menampilkan informasi
$mobil1->tampilkanDetailMobil();

?>