<?php
class Mahasiswa
{
    public $nama= "diky";
    public function tampilkanNama(){
        echo "nama:". $this->nama;
    }
    public function tampilkanAlamat(){
        echo "alamat: tangsel";
    }

    public function tampilkanUmur(){
        echo "umur: 22";
    }
}

$mhs = new Mahasiswa();
$mhs->tampilkanNama();
$mhs->tampilkanAlamat();
$mhs->tampilkanUmur();

?>
