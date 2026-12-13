<?php

namespace App\Support;

class Angka
{
    /** 5.2 -> "5,2", 20.0 -> "20", 1000 -> "1.000" */
    public static function format($nilai): string
    {
        $teks = number_format((float) $nilai, 1, ',', '.');

        return rtrim(rtrim($teks, '0'), ',');
    }
}