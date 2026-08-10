<?php
class Motor {
    public $merek;
    public $warna;
    public $cc;

    public function __construct($merek, $warna, $cc) {
        $this->merek = $merek;
        $this->warna = $warna;
        $this->cc = $cc;
    }

     public function data() {
        echo "Merek Motor: $this->merek <br> Warna: $this->warna <br> Kapasitas Mesin: $this->cc cc <br><br>";
    }
}

echo "<b>LIST MOTOR</b> <br><br>";

$motor1 = new Motor("ducati", "merah", "1100");
$motor1->data();

$motor2 = new Motor("Yamaha NMAX", "Matte Blue", "155");
$motor2->data();

$motor3 = new Motor("Kawasaki Ninja", "Hijau", "250");
$motor3->data();
?>