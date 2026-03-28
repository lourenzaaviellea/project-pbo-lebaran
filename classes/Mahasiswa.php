<?php
class Mahasiswa {
    public $nama;
    public $nim;
    public $jurusan;
    public $nilai;

    public function __construct($nama, $nim, $jurusan, $nilai) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
        $this->nilai = $nilai;
    }

    public function grade() {
        if ($this->nilai >= 85) return "A";
        if ($this->nilai >= 70) return "B";
        if ($this->nilai >= 55) return "C";
        return "D";
    }
}
?>
