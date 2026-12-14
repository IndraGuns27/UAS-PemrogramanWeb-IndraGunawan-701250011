<?php
class Buku
{
    private string $judul;
    private string $penulis;
    private string $kategori;
    private int $stok;
    private string $penerbit;

    public function __construct(string $judul, string $penulis, string $kategori, int $stok, string $penerbit)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->kategori = $kategori;
        $this->setStok($stok);
        $this->penerbit = $penerbit;
    }

    public function getJudul(): string { return $this->judul; }
    public function getPenulis(): string { return $this->penulis; }
    public function getKategori(): string { return $this->kategori; }
    public function getStok(): int { return $this->stok; }
    public function getPenerbit(): string { return $this->penerbit; }

    public function setStok(int $stok): void
    {
        // Validasi: stok tidak boleh negatif
        if ($stok < 0) {
            $stok = 0;
        }
        $this->stok = $stok;
    }

    public function kurangiStok(): bool
    {
        if ($this->stok > 0) {
            $this->stok--;
            return true;
        }
        return false;
    }
}