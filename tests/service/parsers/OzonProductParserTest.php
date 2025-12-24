<?php

namespace service\parsers;

use Igors\OzonParseTest\service\parsers\OzonProductParser;
use PHPUnit\Framework\TestCase;

define("APP_ROOT", __DIR__ . "/../../../");

class OzonProductParserTest extends TestCase
{
    public function testParserOk()
    {
        $mockProductHtml = file_get_contents(APP_ROOT . "resources/tests/pages_ozon/filtr-maslyanyy-mann-filter-w-712-95-w71295-898384900.html");
        $mockProductJson = file_get_contents(APP_ROOT . "resources/tests/pages_ozon/filtr-maslyanyy-mann-filter-w-712-95-w71295-898384900.json");
        $mockProductSku = "mock-product-sku";

        $ozonProductParser = new OzonProductParser();

        $parsed = $ozonProductParser->parseAll($mockProductHtml, $mockProductJson, $mockProductSku);

        $this->assertNotNull($parsed);
        $this->assertSame("Фильтр масляный MANN-FILTER W 712/95 (W71295)", $parsed->title);
        $this->assertSame($mockProductSku, $parsed->sku);
        // ...etc

        // print_r($parsed);
        file_put_contents(APP_ROOT . "results/parsed.txt", print_r($parsed, true));
    }
}