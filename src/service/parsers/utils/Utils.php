<?php

namespace Igors\OzonParseTest\service\parsers\utils;

use Igors\OzonParseTest\model\ITryParsable;
use Igors\OzonParseTest\service\notifications\Notifications;
use Igors\OzonParseTest\service\parsers\exceptions\TryParseException;

class Utils
{
    public static function tryParse(ITryParsable $_tryPrsObj, object $_tryPrsArgs, string $_excMsg = ""): object
    {
        try {
            return $_tryPrsObj::constructIfValid($_tryPrsArgs);
        } catch (\InvalidArgumentException $_iae) {
            //TODO log
            Notifications::processAlert($_excMsg);
            throw new TryParseException($_excMsg . " Details: " . $_iae->getMessage(), $_iae);
        }
    }
}