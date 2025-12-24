<?php

namespace Igors\OzonParseTest\model;

interface ITryParsable
{
    public static function constructIfValid(object $_testObject): object;
}