<?php

namespace App\Exceptions;

use RuntimeException;

class MissingSettingException extends RuntimeException
{
    public static function forKey(string $key): self
    {
        return new self("Pengaturan wajib '{$key}' belum tersedia di database.");
    }

    public static function invalidValue(string $key, string $expectedType): self
    {
        return new self("Nilai pengaturan '{$key}' di database tidak valid untuk tipe {$expectedType}.");
    }
}
