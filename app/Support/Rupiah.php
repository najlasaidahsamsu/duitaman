<?php

namespace App\Support;

class Rupiah
{
    public static function format(int|float $nilai): string
    {
        return ($nilai < 0 ? '-Rp' : 'Rp') . number_format(abs($nilai), 0, ',', '.');
    }

    /** "25.000" atau "Rp 25000" menjadi "25000". Tanda minus dan huruf lain dibiarkan agar gagal validasi. */
    public static function bersihkan(mixed $nilai): string
    {
        return preg_replace('/^rp|[.\s]/i', '', trim((string) $nilai));
    }
}
