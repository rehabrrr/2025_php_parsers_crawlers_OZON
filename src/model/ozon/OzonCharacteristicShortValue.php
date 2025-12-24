<?php

namespace Igors\OzonParseTest\model\ozon;

use Igors\OzonParseTest\model\ITryParsable;
use InvalidArgumentException;

class OzonCharacteristicShortValue implements ITryParsable
{
    public string $text;
    public string $link;

    #[\Override]
    public static function constructIfValid(object $_testObject): OzonCharacteristicShortValue
    {
        $retOzonCharacteristicShortValue = new OzonCharacteristicShortValue();

        if (isset($_testObject->text) && is_string($_testObject->text)) {
            $retOzonCharacteristicShortValue->text = $_testObject->text;
        }

        if (isset($_testObject->link) && is_string($_testObject->link)) {
            $retOzonCharacteristicShortValue->link = $_testObject->link;
        }

        if (empty($retOzonCharacteristicShortValue->text)) {
            throw new InvalidArgumentException(get_called_class() . "::constructIfValid error");
        }

        return $retOzonCharacteristicShortValue;
    }
}