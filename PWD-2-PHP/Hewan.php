<?php
class Hewan {
    // Atribut private (enkapsulasi)
    private $nama;
    private $umur;

    // Method Setter untuk mengisi nilai atribut
    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function setUmur($umur) {
        $this->umur = $umur;
    }

    // Method Getter untuk mengambil nilai atribut
    public function getNama() {
        return $this->nama;
    }

    public function getUmur() {
        return $this->umur;
    }
}
?>