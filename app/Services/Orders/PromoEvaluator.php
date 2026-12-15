<?php

namespace App\Services\Orders;

use App\Models\Package;
use App\Models\Promo;
use RuntimeException;

class PromoEvaluator
{
    public function evaluate(string $rawCode, Package $package): array
    {
        $code = strtoupper(trim($rawCode));
        if ($code === '') {
            throw new RuntimeException('Kode promo tidak boleh kosong.');
        }

        $promo = Promo::query()->with('packages')->where('code', $code)->first();
        if ($promo === null || ! $promo->is_active) {
            throw new RuntimeException("Kode promo {$code} tidak ditemukan atau tidak aktif.");
        }

        $now = now();
        if ($promo->starts_at !== null && $promo->starts_at->isFuture()) {
            throw new RuntimeException("Kode promo {$code} belum mulai berlaku.");
        }

        if ($promo->ends_at !== null && $promo->ends_at->isPast()) {
            throw new RuntimeException("Kode promo {$code} sudah berakhir.");
        }

        if ($promo->usage_limit !== null && $promo->used_count >= $promo->usage_limit) {
            throw new RuntimeException("Kuota pemakaian kode promo {$code} sudah habis.");
        }

        if ($package->price < $promo->min_order_amount) {
            throw new RuntimeException("Kode promo {$code} mensyaratkan minimal order Rp ".number_format($promo->min_order_amount, 0, ',', '.').'.');
        }

        if ($promo->packages->isNotEmpty() && ! $promo->packages->contains('id', $package->id)) {
            throw new RuntimeException("Kode promo {$code} tidak berlaku untuk paket {$package->name}.");
        }

        if ($promo->discount_type === 'percent') {
            $discount = (int) floor(($package->price * $promo->discount_value) / 100);
            if ($promo->max_discount_amount !== null) {
                $discount = min($discount, $promo->max_discount_amount);
            }
        } else {
            $discount = $promo->discount_value;
        }

        $discount = max(0, min($discount, $package->price - 1000));

        return [
            'promo' => $promo,
            'discount' => $discount,
        ];
    }
}
