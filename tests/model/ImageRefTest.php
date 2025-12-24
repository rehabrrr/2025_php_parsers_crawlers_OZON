<?php declare(strict_types=1);

namespace model;

use Igors\OzonParseTest\model\ImageRef;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class ImageRefTest extends TestCase
{
    public function testCreateFileName(): void
    {
        $id = Uuid::uuid4();
        $sourceUrl = "https://ir.ozone.ru/s3/multimedia-1-1/wc500/6970615705.jpg";

        $imageRef = new ImageRef($id, $sourceUrl);
        $resultFileName = $imageRef->asFileName();

        $this->assertSame($resultFileName, $id . "_6970615705.jpg");
    }
}