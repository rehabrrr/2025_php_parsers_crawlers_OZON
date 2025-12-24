<?php
require_once __DIR__ . '/../vendor/autoload.php';
define("APP_ROOT", __DIR__ . "/../");

use Igors\OzonParseTest\service\parsers\exceptions\TryParseException;

use Igors\OzonParseTest\service\parsers\OzonProductParser;

$productUrl = "https://www.ozon.ru/product/filtr-maslyanyy-mann-filter-w-712-95-w71295-898384900/";
$ozonProductParser = new OzonProductParser();
try {
    $parsed = $ozonProductParser->parse($productUrl);
    file_put_contents(APP_ROOT . "results/parsed_main.txt", print_r($parsed, true));
} catch (TryParseException $_tpe) {
    echo $_tpe->getMessage();
}
