<?php

namespace Igors\OzonParseTest\service\parsers\exceptions;

class TryParseException extends \RuntimeException
{
    public function __construct(string $_excMsg = "", \Throwable $_excPrv = null)
    {
        parent::__construct(message: $_excMsg, previous: $_excPrv);
    }
}