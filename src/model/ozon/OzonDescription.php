<?php

namespace Igors\OzonParseTest\model\ozon;

use Igors\OzonParseTest\model\ITryParsable;
use InvalidArgumentException;

class OzonDescription implements ITryParsable
{
    public string $title;
    public string $imgSrc;
    public string $imgSrcMobile;
    public array $textContent;

    #[\Override]
    public static function constructIfValid(object $_testObject): OzonDescription
    {
        $retOzonDescription = new OzonDescription();

        if (isset($_testObject->title->content[0])) {
            $retOzonDescription->title = $_testObject->title->content[0];
        }

        if (isset($_testObject->text->content) && is_array($_testObject->text->content)) {
            $retOzonDescription->textContent = $_testObject->text->content;
        }

        if (isset($_testObject->img) && is_object($_testObject->img)) {
            if (isset($_testObject->img->src)) {
                $retOzonDescription->imgSrc = $_testObject->img->src;
            }
            if (isset($_testObject->img->srcMobile)) {
                $retOzonDescription->imgSrcMobile = $_testObject->img->srcMobile;
            }
        }

        if (empty($retOzonDescription->title) &&
            empty($retOzonDescription->textContent) /*&&
            empty($retOzonDescription->imgSrc) &&
            empty($retOzonDescription->imgSrcMobile)*/ ) {
            throw new InvalidArgumentException(get_called_class() . "::constructIfValid error");
        }

        return $retOzonDescription;
    }
}