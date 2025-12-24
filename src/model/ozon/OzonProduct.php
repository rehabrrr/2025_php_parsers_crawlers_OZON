<?php

namespace Igors\OzonParseTest\model\ozon;

use Ramsey\Uuid\Uuid;

class OzonProduct
{
    public string $id;
    public string $sku;
    public string $title;
    public OzonCategory $category;
    public string $type;
    public string $country;
    public string $partNoOrArticleNumber;
    public string $countryManufacturer;
    public array $imageRefs;
    public array $descriptions;
    public array $characteristics;

    public function __construct()
    {
        $this->id = Uuid::uuid4();
        $this->category = new OzonCategory();
    }
}