<?php
/**
 * Contoh Polymorphism 1 (abstract)
 * Latihan7.5.php
 */

// Class abstrak (abstract class) didefinisikan sebagai class yang tidak bisa diinstansiasi menjadi object.
// Class abstrak setidaknya memiliki satu method abstrak (abstract method).
// Untuk menggunakan sebuah class abstrak, kita harus membuat class turunan dari class abstrak tersebut.
// Tujuan dari dibuat abstract class adalah agar setiap class turunan menggunakan method abstrak pada class induk secara fleksibel,
// jadi pada method abstrak di class induk hanya terdapat signature saja tanpa isi yang konkrit.

abstract class Hewan {
    abstract public function Makan();
    abstract public function Bergerak();
    abstract public function Beranak();
}

class Burung extends Hewan {
    public function Makan() {
        return "Burung makan biji-bijian<br/>";
    }

    public function Bergerak() {
        return "Burung bergerak dengan berjalan, terbang dan melompat<br/>";
    }

    public function Beranak() {
        return "Burung beranak dengan bertelur<br/>";
    }
}

class Kambing extends Hewan {
    public function Makan() {
        return "Kambing makan rumput<br/>";
    }

    public function Bergerak() {
        return "Kambing bergerak dengan berjalan dan berlari<br/>";
    }

    public function Beranak() {
        return "Kambing beranak dengan melahirkan<br/>";
    }
}


// Instansiasi objek
$burung = new Burung();
$kambing = new Kambing();

echo "<b>Perilaku Burung : </b><br/>";
echo $burung->Makan()."<br/>";
echo $burung->Bergerak()."<br/>";
echo $burung->Beranak()."<br/>";

echo "<br/>";

echo "<b>Perilaku Kambing : </b><br/>";
echo $kambing->Makan()."<br/>";
echo $kambing->Bergerak()."<br/>";
echo $kambing->Beranak()."<br/>";

?>