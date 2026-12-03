<?php
class Pegawai {
    private $nip;
    private $nama;
    protected $gajiPokok = 6000000;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    final public function getNip() {
        return $this->nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getJenis() {
        return "Umum";
    }

    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai {
    public function getJenis() {
        return "Tetap";
    }

    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

class PegawaiKontrak extends Pegawai {
    public function getJenis() {
        return "Kontrak";
    }

    public function hitungGaji() {
        return 4000000;
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pgw) {
        echo "NIP : " . $pgw->getNip() . "<br>";
        echo "Nama : " . $pgw->getNama() . "<br>";
        echo "Jenis : " . $pgw->getJenis() . "<br>";
        echo "Gaji : Rp" . number_format(
            $pgw->hitungGaji(), 0, ',', '.'
        );
        echo "<hr>";
    }
}

$dataPegawai = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();
foreach ($dataPegawai as $pgw) {
    $laporan->tampilkan($pgw);
}