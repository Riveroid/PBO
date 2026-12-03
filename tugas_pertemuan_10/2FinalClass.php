<?php
final class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
}

#class Mobil extends Kendaraan {}

$objek = new Kendaraan();
$objek->berjalan();