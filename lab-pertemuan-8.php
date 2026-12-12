<?php
// LAB 9 - Exception (bagian PHPUnit dikerjakan lokal, kirim tautan repositori)
// Spesifikasi:
//  - NilaiTidakValidException & SaldoTidakCukupException extends Exception
//  - Siswa(): setNilai(int) melempar NilaiTidakValidException jika di luar 0-100
//  - Rekening(float $saldo): tarik(float) melempar SaldoTidakCukupException; getSaldo(): float

class NilaiTidakValidException extends Exception
{
}

class SaldoTidakCukupException extends Exception
{
}

class Siswa
{
    private int $nilai = 0;

    public function setNilai(int $nilai): void
    {
       if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException("Nilai {$nilai} tidak valid. Harus antara 0 sampai 100.");
        }

        $this->nilai =$nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

class Rekening
{
    public function __construct(private float $saldo = 0)
    {
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah >$this->saldo) {
            throw new SaldoTidakCukupException("Saldo tidak mencukupi untuk menarik Rp {$jumlah}.");
        }

        $this->saldo -=$jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}

// Uji coba exception handling
try {
    $siswa = new Siswa();$siswa->setNilai(85);
    echo "Nilai siswa berhasil disimpan: " . $siswa->getNilai() . "\n";
    $siswa->setNilai(150); } catch (NilaiTidakValidException$e) {
    echo "Tertangkap Exception Siswa: " . $e->getMessage() . "\n";
}

try {
    $rek = new Rekening(500000);$rek->tarik(200000);
    echo "Penarikan berhasil, sisa saldo: Rp " . $rek->getSaldo() . "\n";
    $rek->tarik(400000); } catch (SaldoTidakCukupException$e) {
    echo "Tertangkap Exception Rekening: " . $e->getMessage() . "\n";
}