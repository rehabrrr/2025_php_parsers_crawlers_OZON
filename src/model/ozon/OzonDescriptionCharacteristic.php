<?php

namespace Igors\OzonParseTest\model\ozon;

use Igors\OzonParseTest\model\ITryParsable;
use InvalidArgumentException;

class OzonDescriptionCharacteristic implements ITryParsable
{
    public string $title;
    public string $content;

    #[\Override]
    public static function constructIfValid(object $_testObject): OzonDescriptionCharacteristic
    {
        $retOzonDescriptionCharacteristic = new OzonDescriptionCharacteristic();

        if (isset($_testObject->title) && is_string($_testObject->title)) {
            $retOzonDescriptionCharacteristic->title = $_testObject->title;
        }

        if (isset($_testObject->content) && is_string($_testObject->content)) {
            $retOzonDescriptionCharacteristic->content = $_testObject->content;
        }

        if (empty($retOzonDescriptionCharacteristic->title) &&
            empty($retOzonDescriptionCharacteristic->content)) {
            throw new InvalidArgumentException(get_called_class() . "::constructIfValid error");
        }

        return $retOzonDescriptionCharacteristic;
    }
}