<?php

class RekeningBank {

    // Constant
    const NAMA_BANK = "Bank Indonesia";

    // Property private
    private $namaPemilik;
    private $saldo;

    // Constructor
    public function __construct($namaPemilik, $saldo) {
        $this->namaPemilik = $namaPemilik;
        $this->saldo = $saldo;
    }

    // Getter
    public function getNamaPemilik() {
        return $this->namaPemilik;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    // Setter
    public function setNamaPemilik($namaPemilik) {
        $this->namaPemilik = $namaPemilik;
    }

    // Menambahkan saldo
    public function tambahSaldo($jumlah) {
        $this->saldo += $jumlah;
    }

    // Menampilkan informasi rekening
    public function tampilkanInformasi() {
        echo "=== INFORMASI REKENING ===\n";
        echo "Nama Bank    : " . self::NAMA_BANK . "\n";
        echo "Nama Pemilik : " . $this->namaPemilik . "\n";
        echo "Saldo        : Rp" . number_format($this->saldo, 0, ',', '.') . "\n";
    }
}

// Membuat objek
$rekening1 = new RekeningBank("Andi", 1000000);

// Menambahkan saldo
$rekening1->tambahSaldo(500000);

// Menampilkan informasi
$rekening1->tampilkanInformasi();

?>