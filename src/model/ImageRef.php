<?php

namespace Igors\OzonParseTest\model;

class ImageRef
{
    private static string $FILE_NAME_FORMAT = "%s_%s";
    public string $id;
    public string $sourceUrl;
    public string $notes;

    public function __construct($_id, $_sourceUrl, $_notes = "")
    {
        $this->id = $_id;
        $this->sourceUrl = $_sourceUrl;
        $this->notes = $_notes;
    }

    public function asFileName(): string
    {
        return sprintf(
            self::$FILE_NAME_FORMAT,
            $this->id,
            trim(strrchr($this->sourceUrl, "/"), "/")
        );
    }

    public function withSize(int $_imageSize): string
    {
        return preg_replace("~/wc([0-9]+)/~", "/wc" . $_imageSize . "/", $this->sourceUrl);
    }
}