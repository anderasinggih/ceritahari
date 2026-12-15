<?php

namespace App\Services\Qris;

use InvalidArgumentException;

class QrisConverter
{
    public static function toDynamic(string $staticPayload, int $amount): string
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal QRIS dinamis harus lebih besar dari 0.');
        }

        $cleaned = trim($staticPayload);
        $validation = QrisValidator::validate($cleaned);
        if (! $validation['valid']) {
            throw new InvalidArgumentException(implode(' ', $validation['errors']));
        }

        $elements = QrisParser::parseTlv($cleaned);
        $managedTags = ['54', '55', '56', '57', '63'];
        $result = [];
        $amountInserted = false;
        $pointOfInitiationSet = false;

        foreach ($elements as $el) {
            if (in_array($el['tag'], $managedTags, true)) {
                continue;
            }

            if ($el['tag'] === '01') {
                $result[] = ['tag' => '01', 'value' => '12'];
                $pointOfInitiationSet = true;
                continue;
            }

            if ($el['tag'] === '58' && ! $amountInserted) {
                $result[] = ['tag' => '54', 'value' => (string) $amount];
                $amountInserted = true;
            }

            $result[] = ['tag' => $el['tag'], 'value' => $el['value']];
        }

        if (! $pointOfInitiationSet) {
            array_splice($result, 1, 0, [['tag' => '01', 'value' => '12']]);
        }

        if (! $amountInserted) {
            throw new InvalidArgumentException('Tag 58 tidak ditemukan sehingga nominal QRIS tidak dapat disisipkan.');
        }

        $body = '';
        foreach ($result as $item) {
            $len = str_pad((string) strlen($item['value']), 2, '0', STR_PAD_LEFT);
            $body .= $item['tag'].$len.$item['value'];
        }

        $crcInput = $body.'6304';
        $crc = QrisCrc16::calculate($crcInput);

        return $crcInput.$crc;
    }
}
