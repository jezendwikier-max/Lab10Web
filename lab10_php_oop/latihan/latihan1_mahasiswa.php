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

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "<p>NIM: " . htmlspecialchars($this->nim)
            . "<br>Nama: " . htmlspecialchars($this->nama)
            . "<br>Program Studi: " . htmlspecialchars($this->programStudi) . "</p>";
    }
}

$daftar = [
    new Mahasiswa("001", "Andi", "Teknik Informatika"),
    new Mahasiswa("002", "Budi", "Sistem Informasi"),
    new Mahasiswa("003", "Citra", "Teknik Industri"),
];

echo "<h3>Sebelum diubah</h3>";
foreach ($daftar as $m) $m->tampilkanData();

$daftar[1]->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah program studi mahasiswa kedua diubah (yang lain tetap)</h3>";
foreach ($daftar as $m) $m->tampilkanData();
