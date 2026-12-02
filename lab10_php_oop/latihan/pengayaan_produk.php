<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga = 0, $stok = 0)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = 0;
        $this->stok = 0;
        $this->ubahHarga($harga);
        $this->tambahStok($stok);
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru < 0) return false;
        $this->harga = $hargaBaru;
        return true;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah < 0) return false;
        $this->stok += $jumlah;
        return true;
    }

    public function tampilkanInfo()
    {
        echo "<p>Kode: " . htmlspecialchars($this->kode)
            . "<br>Nama: " . htmlspecialchars($this->nama)
            . "<br>Harga: Rp " . number_format($this->harga, 0, ',', '.')
            . "<br>Stok: " . (int)$this->stok . "</p>";
    }
}

$p = new Produk("P001", "Keyboard", 150000, 10);
$p->tampilkanInfo();
$p->ubahHarga(175000);
$p->tambahStok(5);
$p->tampilkanInfo();
