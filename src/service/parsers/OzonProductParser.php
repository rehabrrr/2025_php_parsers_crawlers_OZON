<?php

namespace Igors\OzonParseTest\service\parsers;

use Igors\OzonParseTest\model\ImageRef;
use Igors\OzonParseTest\model\LinkRef;
use Igors\OzonParseTest\model\ozon\OzonCharacteristic;
use Igors\OzonParseTest\model\ozon\OzonDescription;
use Igors\OzonParseTest\model\ozon\OzonDescriptionCharacteristic;
use Igors\OzonParseTest\model\ozon\OzonProduct;
use Igors\OzonParseTest\service\notifications\Notifications;
use Igors\OzonParseTest\service\parsers\utils\CurlUtil;
use Igors\OzonParseTest\service\parsers\utils\Utils;
use ValueError;

require(APP_ROOT . 'vendor/electrolinux/phpquery/phpQuery/phpQuery.php');

class OzonProductParser
{
    const bool JSON_AS_OBJECT = false;
    const bool JSON_AS_ARRAY = true;
    const string PRODUCT_DESCRIPTION_AND_CHARACTERISTICS_JSON_URL_TMPL = "https://www.ozon.ru/api/entrypoint-api.bx/page/json/v2?url=%s/?layout_page_index=2&layout_container=pdpPage2column";
    private static array $OZON_HTTP_HEADERS = [
        "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0",
        "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8",
        "Accept-Language: en-US,en;q=0.5",
        "Upgrade-Insecure-Requests: 1",
        "Sec-Fetch-Dest: document",
        "Sec-Fetch-Mode: navigate",
        "Sec-Fetch-Site: none",
        "Sec-Fetch-User: ?1",
        "Connection: keep-alive"
    ];

    private string $secureETCCookieValue;
    private \phpQueryObject $pqDocument;

    public function __construct()
    {
        [$response, $responseHeaders] = CurlUtil::httpRequest("HEAD", "https://www.ozon.ru/", self::$OZON_HTTP_HEADERS, false);
        $this->secureETCCookieValue = CurlUtil::getCookieByName(implode(";", $responseHeaders["set-cookie"]), "__Secure-ETC");
    }

    public function getPage($_url): array
    {
        $cookies = implode(";", [
            "__Secure-ab-group=50;",
            "__Secure-access-token=9.0.COFFu5JoShCO71SiJ29fvg.50.AYQ4vtH-v1EqPmsYRkKKjuqSB84TgRc-ydX9ge3dKdDMWn-y6qEBFoecU-Zw6bo8H_B6Dl9VQ5V-a07MHyWz5gS1sRr1S7v1KGNqcLCjPgGe..20251013000311.0qp7sld5IYlxIhOrdvxhPc4Np5vHTiBNkTsGEaMFFb8.198302b250821d76b",
            "__Secure-ETC=" . $this->secureETCCookieValue,
            "__Secure-ext_xcid=ea3903bab4c58e06631accc212ea2d8f",
            "__Secure-refresh-token=9.0.COFFu5JoShCO71SiJ29fvg.50.AYQ4vtH-v1EqPmsYRkKKjuqSB84TgRc-ydX9ge3dKdDMWn-y6qEBFoecU-Zw6bo8H_B6Dl9VQ5V-a07MHyWz5gS1sRr1S7v1KGNqcLCjPgGe..20251013000311.oMpakVxqszBUabOfAMLasKyyC9Y_eyYnun1Z73RAeQ0.13944d69f2c36fca8",
            "__Secure-user-id=0",
            "abt_data=7.ZYWqm4sVA2c9IfJrd2VsDWc_acpGl0glgx1XrkVtdag_S8NNj9EUzJoabAgRgWR_OdqdAO9x9KxeEpjG9GuJBu65PxJIH0mFZ1gm3UA_NtQNhfUJ_3HSnmXFYguGRIt7lPm9LbsbgFUhap4n4MGRJ7-zBZBmUeEfMo6fMjbJJLJ7OxLqj3GgdhRWSBt4RF6hSnPRrgn8ggTiobEFNplFZz7Y3F74Zu2bsZsizn7nHwZ8CWFsc-WVQrC25mHM14qH6ZY-6OqsGL2ROAjYSBw73fLjs3x78ezAVzWfKHC3GizmAVpghzhTReArx8EJ7SuF9z0mgSJTEPVwPLHU_pOzJdmbI4xBYb1A3k-E9UwyvS4u8uOcQbSeI1rzGPgHzKaZN95QYUtEXLWT9Wp52ren7ZsOIjQu0cTWCX7wsJ3lRcyPo5yZIAaxWS-BfEA9vESFZddTPgn3mR8HoteFmK9YqrlMgKuO-476vd14uXyk4tZ8fUsih51I1fQnfeS2Bsr16AQjEDa9yOlw0_KM--u8jSe6BY0RoqC6KSANMAyTYGSWQZYZ_j32WFSM7GU8thjy1cwwtGLUE9efYEj4x4rBZag6wH78JwvmbeYVY51DrhU1FmsDiL8j2CsKIJU",
            "guest=true",
            "rfuid=LTE5NTAyNjU0NzAsMzUuNzQ5OTcyMDkzODUwMzc0LC02NzkyODMxMDksV2luZG93cyBOVCAxMC4wOyBXaW42NDsgeDY0LDE2NzUzMzAwNzIsVzNzaWJtRnRaU0k2SWxCRVJpQldhV1YzWlhJaUxDSmtaWE5qY21sd2RHbHZiaUk2SWxCdmNuUmhZbXhsSUVSdlkzVnRaVzUwSUVadmNtMWhkQ0lzSW0xcGJXVlVlWEJsY3lJNlczc2lkSGx3WlNJNkltRndjR3hwWTJGMGFXOXVMM0JrWmlJc0luTjFabVpwZUdWeklqb2ljR1JtSW4wc2V5SjBlWEJsSWpvaWRHVjRkQzl3WkdZaUxDSnpkV1ptYVhobGN5STZJbkJrWmlKOVhYMHNleUp1WVcxbElqb2lRMmh5YjIxbElGQkVSaUJXYVdWM1pYSWlMQ0prWlhOamNtbHdkR2x2YmlJNklsQnZjblJoWW14bElFUnZZM1Z0Wlc1MElFWnZjbTFoZEN…ZJbEJ2Y25SaFlteGxJRVJ2WTNWdFpXNTBJRVp2Y20xaGRDSXNJbTFwYldWVWVYQmxjeUk2VzNzaWRIbHdaU0k2SW1Gd2NHeHBZMkYwYVc5dUwzQmtaaUlzSW5OMVptWnBlR1Z6SWpvaWNHUm1JbjBzZXlKMGVYQmxJam9pZEdWNGRDOXdaR1lpTENKemRXWm1hWGhsY3lJNkluQmtaaUo5WFgxZCxXeUpsYmkxVlV5SXNJbVZ1TFZWVElpd2laVzRpWFE9PSwwLDEsMCwyNCwyMzc0MTU5MzAsLTEsMjI3MTI2NTIwLDAsMSwwLC00OTEyNzU1MjMsSUU1bGRITmpZWEJsSUVkbFkydHZJRmRwYmpNeUlEVXVNQ0FvVjJsdVpHOTNjeWtnTWpBeE1EQXhNREVnVFc5NmFXeHNZUT09LGUzMD0sNjUsNTIxMDUxOTExLDEsMSwtMSwxNjk5OTU0ODg3LDE2OTk5NTQ4ODcsLTExMTg1NjkwMywxNg==",
            "xcid=1714927384a0d3012cf3004a7542dc47"
        ]);
        // echo("cookies:\n" . $cookies . "\n\n");

        [$response, $responseHeaders] = CurlUtil::httpRequest("GET", $_url, array_merge(self::$OZON_HTTP_HEADERS, ["Cookie: " . $cookies]));

        return [$response, $responseHeaders];
    }

    public function parse(string $_productUrl): OzonProduct
    {
        [$responseHtmlString] = $this->getPage($_productUrl);
        [$responseJsonString] = $this->getPage(self::getProductDescriptionAndCharacteristicsJsonUrl($_productUrl));

        return $this->parseAll($responseHtmlString, $responseJsonString, self::getProductSku($_productUrl));
    }

    public function parseAll(string $_responseHtmlString, string $_responseJsonString, string $_productSku): OzonProduct
    {
        $retOzonProduct = new OzonProduct();
        $retOzonProduct->sku = $_productSku;

        $this->parseProductPage($retOzonProduct, $_responseHtmlString);
        $this->parseProductDescriptionAndCharacteristicsJson($retOzonProduct, $_responseJsonString);

        return $retOzonProduct;
    }

    public function parseProductPage(OzonProduct &$_refOzonProduct, string $_productHtmlString): void
    {
        //TODO add error handling
        //TODO add log
        $this->pqDocument = \phpQuery::newDocument($_productHtmlString);

        $_refOzonProduct->title = trim($this->pqDocument->find('div[data-widget="webProductHeading"] h1')->text());
        
        // $_refOzonProduct->category->rawString = $this->pqDocument->find('div[data-widget="breadCrumbs"] ol')->htmlOuter();
        foreach ($this->pqDocument->find('div[data-widget="breadCrumbs"] li') as $li) {
            $a = pq($li)->find("a");
            $_refOzonProduct->category->links[] = new LinkRef(trim($a->attr("href")), trim($a->text()));
        }

        foreach ($this->pqDocument->find('div[data-widget="webGallery"] img[srcset^="http"]') as $img) {
            $_refOzonProduct->imageRefs[] = new ImageRef($_refOzonProduct->id, strrchr(trim(pq($img)->attr("srcset")), " ", true));
        }

        $_refOzonProduct->type = $this->findShortCharacteristicsByName("Тип");
        $_refOzonProduct->country = $this->findShortCharacteristicsByName("Страна-изготовитель");
        $_refOzonProduct->countryManufacturer = $this->findShortCharacteristicsByName("Страна-изготовитель");
        $_refOzonProduct->partNoOrArticleNumber = $this->findShortCharacteristicsByName("Партномер");
    }

    public function parseProductDescriptionAndCharacteristicsJson(OzonProduct &$_refOzonProduct, string $_responseJsonString): void
    {
        try {
            $responseJson = json_decode($_responseJsonString, self::JSON_AS_ARRAY);
        } catch (ValueError $_ve) {
            //TODO add log
            Notifications::processAlert("Something wrong with Ozon product parser. Details: ...");
            throw new \RuntimeException("Exception while parsing product description and characteristics.");
        }

        if (is_null($responseJson) || !array_key_exists("widgetStates", $responseJson)) {
            //TODO add log
            Notifications::processAlert("Something wrong with Ozon product parser. Details: ...");
            throw new \RuntimeException("Exception while parsing product description and characteristics.");
        }

        // $ret = [];

        foreach ($responseJson["widgetStates"] as $keyName => $jsonString) {
            // Описание
            if (str_starts_with($keyName, "webDescription-")) {
                $webDescriptionJson = json_decode($jsonString, self::JSON_AS_OBJECT);
                if (isset($webDescriptionJson->richAnnotationJson->content) && is_array($webDescriptionJson->richAnnotationJson->content)) {
                    foreach ($webDescriptionJson->richAnnotationJson->content as $content) {
                        if (is_object($content)) {
                            if (isset($content->blocks) && is_array($content->blocks)) {
                                foreach ($content->blocks as $blocksContent) {
                                    $_refOzonProduct->descriptions[] = Utils::tryParse(new OzonDescription, $blocksContent, "Something wrong with Ozon product parser.");
                                }
                            } else {
                                $_refOzonProduct->descriptions[] = Utils::tryParse(new OzonDescription, $content, "Something wrong with Ozon product parser.");
                            }
                        }
                    }
                }
                if (isset($webDescriptionJson->characteristics) && is_array($webDescriptionJson->characteristics)) {
                    foreach ($webDescriptionJson->characteristics as $characteristic) {
                        $_refOzonProduct->descriptions[] = Utils::tryParse(new OzonDescriptionCharacteristic, $characteristic, "Something wrong with Ozon product parser.");
                    }
                }
            }
            // Характеристики
            if (str_starts_with($keyName, "webCharacteristics-")) {
                $webCharacteristicsJson = json_decode($jsonString, self::JSON_AS_OBJECT);
                if (isset($webCharacteristicsJson->characteristics) && is_array($webCharacteristicsJson->characteristics)) {
                    foreach ($webCharacteristicsJson->characteristics as $characteristic) {
                        $_refOzonProduct->characteristics[] = Utils::tryParse(new OzonCharacteristic, $characteristic, "Something wrong with Ozon product parser.");
                    }
                }
            }
        }
    }

    public static function getProductDescriptionAndCharacteristicsJsonUrl(string $_productUrl): string
    {
        return sprintf(
            self::PRODUCT_DESCRIPTION_AND_CHARACTERISTICS_JSON_URL_TMPL,
            urlencode("/product/" . self::getProductSku($_productUrl))
        );
    }

    public static function getProductSku(string $_productUrl): string
    {
        if (preg_match("~product/(.+?)/~", $_productUrl, $matches)) {
            return $matches[1];
        } else {
            throw new \RuntimeException("getProductSku error");
        }
    }

    public function findShortCharacteristicsByName($_name): string
    {
        return trim($this->pqDocument
            ->find('div[data-widget="webShortCharacteristics"] span:contains("' . $_name . '")')
            ->parent("div")
            ->next("div")
            ->text());
    }
}