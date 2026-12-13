<?php
require_once 'Buku.php';

class Perpustakaan
{
    private array $daftarBuku = [];
    private array $riwayat = [];

    public function tambahBuku(Buku $buku): void
    {
        $this->daftarBuku[] = $buku;
    }

    public function getDaftarBuku(): array
    {
        return $this->daftarBuku;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    private function cariBuku(string $judul): ?Buku
    {
        foreach ($this->daftarBuku as $buku) {
            if ($buku->getJudul() === $judul) {
                return $buku;
            }
        }
        return null;
    }

    public function pinjamBuku(string $peminjam, string $judul, int $lamaPinjam): string
    {
        // Validasi 1: nama peminjam tidak boleh kosong
        if (trim($peminjam) === '') {
            return 'Gagal: nama peminjam wajib diisi.';
        }

        // Validasi 2: lama pinjam harus 1 sampai 14 hari
        if ($lamaPinjam < 1 || $lamaPinjam > 14) {
            return 'Gagal: lama pinjam harus antara 1 sampai 14 hari.';
        }

        // Validasi 3: buku harus ada
        $buku = $this->cariBuku($judul);
        if ($buku === null) {
            return 'Gagal: buku tidak ditemukan.';
        }

        // Validasi 4: stok harus tersedia
        if (!$buku->kurangiStok()) {
            return 'Gagal: stok buku sedang habis.';
        }

        $this->riwayat[] = [
            'peminjam'    => $peminjam,
            'judul'       => $judul,
            'tglPinjam'   => date('d-m-Y'),
            'tglKembali'  => date('d-m-Y', strtotime("+$lamaPinjam days")),
        ];

        return "Berhasil: $peminjam meminjam \"$judul\" selama $lamaPinjam hari.";
    }

    public function hitungDenda(string $kategori, int $hariTerlambat): int
    {
        if ($hariTerlambat <= 0) {
            return 0;
        }

        switch ($kategori) {
            case 'Novel':
                $tarif = 1000;
                break;
            case 'Majalah':
                $tarif = 3000;
                break;
            case 'Pelajaran':
                $tarif = 2000;
                break;
            case 'Referensi':
                $tarif = 5000;
                break;
            default:
                $tarif = 1500;
        }

        return $tarif * $hariTerlambat;
    }
}