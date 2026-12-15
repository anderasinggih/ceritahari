<?php

namespace Tests\Unit;

use App\Services\Qris\QrisConverter;
use App\Services\Qris\QrisCrc16;
use App\Services\Qris\QrisParser;
use App\Services\Qris\QrisValidator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class QrisEngineTest extends TestCase
{
    private function makeValidStaticQris(): string
    {
        $merchantAccount = '0014ID.CO.QRIS.WWW0206123456';
        $tag26 = '26'.str_pad((string) strlen($merchantAccount), 2, '0', STR_PAD_LEFT).$merchantAccount;
        $body = '000201010211'.$tag26.'5204549953033605802ID5911CERITA HARI6007BANDUNG6304';

        return $body.QrisCrc16::calculate($body);
    }

    public function test_static_qris_validates_and_converts_to_dynamic_with_locked_amount(): void
    {
        $static = $this->makeValidStaticQris();
        $check = QrisValidator::validate($static);
        $this->assertTrue($check['valid']);

        $dynamic = QrisConverter::toDynamic($static, 99123);
        $dynamicCheck = QrisValidator::validate($dynamic);
        $this->assertTrue($dynamicCheck['valid']);

        $parsed = QrisParser::parse($dynamic);
        $this->assertSame('12', $parsed['pointOfInitiation']);
        $this->assertSame('99123', $parsed['amount']);
        $this->assertSame('CERITA HARI', $parsed['merchantName']);
        $this->assertSame('BANDUNG', $parsed['merchantCity']);
    }

    public function test_tampered_crc_fails_validation(): void
    {
        $static = $this->makeValidStaticQris();
        $corrupted = substr($static, 0, -4).'0000';

        $check = QrisValidator::validate($corrupted);
        $this->assertFalse($check['valid']);
        $this->assertNotEmpty($check['errors']);
    }

    public function test_zero_or_negative_amount_throws_exception(): void
    {
        $static = $this->makeValidStaticQris();

        $this->expectException(InvalidArgumentException::class);
        QrisConverter::toDynamic($static, 0);
    }
}
