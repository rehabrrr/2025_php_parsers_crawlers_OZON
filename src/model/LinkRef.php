<?php

namespace Igors\OzonParseTest\model;

class LinkRef
{
    public string $link;
    public string $title;

    public function __construct($_link, $_title)
    {
        $this->link = $_link;
        $this->title = $_title;
    }
}