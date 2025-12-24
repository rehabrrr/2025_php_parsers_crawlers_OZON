<?php

namespace Igors\OzonParseTest\model\ozon;

use Igors\OzonParseTest\model\ITryParsable;
use Igors\OzonParseTest\service\parsers\utils\Utils;
use InvalidArgumentException;

class OzonCharacteristic implements ITryParsable
{
    public string $categoryTitle;
    public array $shorts;

    #[\Override]
    public static function constructIfValid(object $_testObject): OzonCharacteristic
    {
        $retOzonCharacteristic = new OzonCharacteristic();

        if (isset($_testObject->title) && is_string($_testObject->title)) {
            $retOzonCharacteristic->categoryTitle = $_testObject->title;
        }

        if (empty($retOzonCharacteristic->categoryTitle)) {
            throw new InvalidArgumentException(get_called_class() . "::constructIfValid error: no title");
        }

        if (isset($_testObject->short) && is_array($_testObject->short)) {
            foreach ($_testObject->short as $short) {
                $retOzonCharacteristic->shorts[] = Utils::tryParse(new OzonCharacteristicShort, $short, "Something wrong with Ozon product parser.");
            }
        }

        return $retOzonCharacteristic;
    }
}