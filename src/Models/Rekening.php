<?php

namespace App\Models;

use App\Exceptions\SaldoTidakCukupException;

class Rekening
{
    public function __construct(private float $saldo = 0)
    {
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException("Saldo tidak mencukupi.");
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}