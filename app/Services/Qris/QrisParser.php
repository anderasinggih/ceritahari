<?php

namespace App\Services\Qris;

class QrisParser
{
    public static function parseTlv(string $data): array
    {
        $elements = [];
        $pos = 0;
        $totalLength = strlen($data);

        while ($pos < $totalLength) {
            if ($pos + 4 > $totalLength) {
                break;
            }

            $tag = substr($data, $pos, 2);
            $lenStr = substr($data, $pos + 2, 2);
            if (! ctype_digit($lenStr)) {
                break;
            }

            $length = (int) $lenStr;
            if ($pos + 4 + $length > $totalLength) {
                break;
            }

            $value = substr($data, $pos + 4, $length);
            $elements[] = [
                'tag' => $tag,
                'length' => $length,
                'value' => $value,
            ];

            $pos += 4 + $length;
        }

        return $elements;
    }

    public static function parse(string $qrisString): array
    {
        $elements = self::parseTlv(trim($qrisString));
        $map = [];
        foreach ($elements as $el) {
            $map[$el['tag']] = $el['value'];
        }

        return [
            'payloadFormatIndicator' => $map['00'] ?? '',
            'pointOfInitiation' => $map['01'] ?? '',
            'merchantCategoryCode' => $map['52'] ?? '',
            'currency' => $map['53'] ?? '',
            'amount' => $map['54'] ?? null,
            'countryCode' => $map['58'] ?? '',
            'merchantName' => $map['59'] ?? '',
            'merchantCity' => $map['60'] ?? '',
            'crc' => $map['63'] ?? '',
            'elements' => $elements,
        ];
    }
}
