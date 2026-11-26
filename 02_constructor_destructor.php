<?php

class Kendaraan {

    public $merk;
    public $warna;

    // Constructor
    public function __construct($merk, $warna) {
        $this->merk = $merk;
        $this->warna = $warna;

        echo "Objek kendaraan berhasil dibuat!\n";
    }

    // Method
    public function tampilkanInformasi() {
        echo "\n=== INFORMASI KENDARAAN ===\n";
        echo "Merk  : " . $this->merk . "\n";
        echo "Warna : " . $this->warna . "\n";
    }

    // Destructor
    public function __destruct() {
        echo "\nObjek kendaraan telah selesai digunakan.\n";
    }
}

// Membuat objek
$kendaraan1 = new Kendaraan("Toyota", "Putih");

// Memanggil method
$kendaraan1->tampilkanInformasi();

?>