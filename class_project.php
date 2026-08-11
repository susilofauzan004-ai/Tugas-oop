<?php

class hewan {
    public $hewan;
    public $;

    public function __construct($nama, $jenis) {
        $this->nama = $nama;
        $this->jenis = $jenis;
    }

    public function info() {
        echo "Nama: $this->nama, Jenis: $this->jenis<br>";
    }
}
