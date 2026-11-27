<?php
declare(strict_types=1);

namespace DaxPay\OpenSdk\Tests;

use PHPUnit\Framework\TestCase;
use DaxPay\OpenSdk\Util\SignUtil;
use DaxPay\OpenSdk\Util\RsaUtil;

/**
 * 请求签名新口径：HTTP方法大写 + "\n" + 请求路径 + "\n" + 旧待签串
 * 对照 _doc/design/sdk-contract.md 与 plus Java SDK 的 PaySignPathTest
 */
class SignPathTest extends TestCase
{
    use TestKeys;

    private const JSON = '{"mchNo":"M200000001","bizOrderNo":"ORDER1","amount":"101"}';

    public function testBindsMethodAndPath(): void
    {
        $oldSignStr = SignUtil::buildSignStr(self::JSON);

        // 方法自动转大写，路径原样参与
        self::assertSame(
            "POST\n/unipay/pay\n" . $oldSignStr,
            SignUtil::buildSignStr(self::JSON, 'POST', '/unipay/pay')
        );
        self::assertSame(
            "POST\n/unipay/pay\n" . $oldSignStr,
            SignUtil::buildSignStr(self::JSON, 'post', '/unipay/pay')
        );

        // RSA 签名/验签以完整新口径待签串为准
        $signStr = SignUtil::buildSignStr(self::JSON, 'POST', '/unipay/pay');
        $sign = RsaUtil::sign($signStr, $this->privateKey());
        self::assertTrue(RsaUtil::verify($signStr, $sign, $this->publicKey()));
    }

    public function testFallsBackWhenMethodOrPathBlank(): void
    {
        $oldSignStr = SignUtil::buildSignStr(self::JSON);

        // 方法/路径为空时退化为旧口径（响应验签与过渡期回退使用）
        self::assertSame($oldSignStr, SignUtil::buildSignStr(self::JSON, null, '/unipay/pay'));
        self::assertSame($oldSignStr, SignUtil::buildSignStr(self::JSON, 'POST', ' '));
        self::assertSame($oldSignStr, SignUtil::buildSignStr(self::JSON));
    }
}
