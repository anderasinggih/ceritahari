<?php

namespace App\Support;

class MoneyFormatter
{
    public static function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
