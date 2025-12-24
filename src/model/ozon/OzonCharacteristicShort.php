<?php

namespace Igors\OzonParseTest\model\ozon;

use Igors\OzonParseTest\model\ITryParsable;
use Igors\OzonParseTest\service\parsers\utils\Utils;
use InvalidArgumentException;

class OzonCharacteristicShort implements ITryParsable
{
    public string $name;
    public array $values;

    #[\Override]
    public static function constructIfValid(object $_testObject): OzonCharacteristicShort
    {
        $retOzonCharacteristicShort = new OzonCharacteristicShort();

        if (isset($_testObject->name) && is_string($_testObject->name)) {
            $retOzonCharacteristicShort->name = $_testObject->name;
        }

        if (empty($retOzonCharacteristicShort->name)) {
            throw new InvalidArgumentException(get_called_class() . "::constructIfValid error: no title");
        }

        if (isset($_testObject->values) && is_array($_testObject->values)) {
            foreach ($_testObject->values as $value) {
                $retOzonCharacteristicShort->values[] = Utils::tryParse(new OzonCharacteristicShortValue, $value, "Something wrong with Ozon product parser.");
            }
        }

        return $retOzonCharacteristicShort;
    }
}