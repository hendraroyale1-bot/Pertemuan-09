<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Siswa;
use App\Models\Rekening;
use App\Exceptions\NilaiTidakValidException;
use App\Exceptions\SaldoTidakCukupException;

class ValidasiTest extends TestCase
{
    // Skenario Berhasil 1
    public function testSetNilaiValid(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(90);
        $this->assertEquals(90, $siswa->getNilai());
    }

    // Skenario Berhasil 2
    public function testSetNilaiBatasBawahDanAtas(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(0);
        $this->assertEquals(0, $siswa->getNilai());

        $siswa->setNilai(100);
        $this->assertEquals(100, $siswa->getNilai());
    }

    // Skenario Berhasil 3
    public function testTarikSaldoMencukupi(): void
    {
        $rekening = new Rekening(500000);
        $rekening->tarik(200000);
        $this->assertEquals(300000, $rekening->getSaldo());
    }

    // Skenario Gagal 1 (Melempar NilaiTidakValidException)
    public function testSetNilaiDiLuarBatasMelemparException(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        $siswa = new Siswa();
        $siswa->setNilai(150);
    }

    // Skenario Gagal 2 (Melempar SaldoTidakCukupException)
    public function testTarikMelebihiSaldoMelemparException(): void
    {
        $this->expectException(SaldoTidakCukupException::class);

        $rekening = new Rekening(100000);
        $rekening->tarik(250000);
    }
}