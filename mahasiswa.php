
<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
        echo "<hr>";
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("20261001", "Andi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("20261002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("20261003", "Citra", "Manajemen");

// Menampilkan data awal
echo "<h2>Data Mahasiswa</h2>";

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

// Mengubah program studi mahasiswa pertama
echo "<h2>Setelah Perubahan Program Studi</h2>";

$mahasiswa1->ubahProgramStudi("Teknik Komputer");
$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

?>
