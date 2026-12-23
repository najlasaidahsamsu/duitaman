<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

abstract class Controller
{
    /** Bulan dari ?bulan=2026-12. Bulan lampau dihitung penuh sampai hari terakhir. */
    protected function bulan(Request $request): Carbon
    {
        $input = $request->query('bulan');

        if (is_string($input) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $input) && $input < now()->format('Y-m')) {
            return Carbon::createFromFormat('!Y-m', $input)->endOfMonth();
        }

        return now();
    }
}
