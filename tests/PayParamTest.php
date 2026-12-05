<?php
declare(strict_types=1);

namespace DaxPay\OpenSdk\Tests;

use PHPUnit\Framework\TestCase;
use DaxPay\OpenSdk\Util\SignUtil;

/**
 * 支付参数 autoBarcode 序列化契约
 *
 * PHP SDK 入参为关联数组：未设置该键时 json_encode 不会输出，字段不进入报文与待签串；
 * 置 true 时以 autoBarcode=true 参与签名。
 */
class PayParamTest extends TestCase
{
    public function testAutoBarcodeOmittedWhenUnset(): void
    {
        $param = [
            'bizOrderNo' => 'PAY20261205001',
            'title'      => '测试商品',
            'amount'     => 100,
            'authCode'   => '134567890123456789',
        ];
        $json = json_encode($param, \JSON_UNESCAPED_UNICODE);
        self::assertIsString($json);
        self::assertStringNotContainsString('autoBarcode', $json);
        self::assertStringNotContainsString('autoBarcode', SignUtil::buildSignStr($json));
    }

    public function testAutoBarcodeParticipatesInSign(): void
    {
        $param = [
            'bizOrderNo'  => 'PAY20261205002',
            'title'       => '测试商品',
            'amount'      => 100,
            'authCode'    => '134567890123456789',
            'autoBarcode' => true,
        ];
        $json = json_encode($param, \JSON_UNESCAPED_UNICODE);
        self::assertIsString($json);
        self::assertStringContainsString('"autoBarcode":true', $json);
        self::assertStringContainsString('autoBarcode=true', SignUtil::buildSignStr($json));
    }
}
