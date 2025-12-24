<?php

namespace Igors\OzonParseTest\service\parsers\utils;

// "quick and dirty"-решение c CURL.
// TODO использовать, например, Guzzle

class CurlUtil
{
    public static function httpRequest(string $_method, string $_url, array $_headers, bool $_followRedirect = true): array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $_url);
        if (strtoupper($_method) == "HEAD") {
            curl_setopt($ch, CURLOPT_NOBODY, true);
        }
        if (strtoupper($_method) == "POST") {
            curl_setopt($ch, CURLOPT_POST, true);
        }
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $_followRedirect);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CAINFO, APP_ROOT . "resources/ssl_cert/cacert-2025-09-09.pem");

        curl_setopt($ch, CURLOPT_HTTPHEADER, $_headers);

        $responseHeaders = [];
        curl_setopt($ch, CURLINFO_HEADER_OUT, true);
        curl_setopt($ch, CURLOPT_HEADERFUNCTION,
            function ($curl, $header) use (&$responseHeaders) {
                $len = strlen($header);
                $header = explode(':', $header, 2);
                if (count($header) < 2) { // ignore invalid headers
                    return $len;
                }

                $responseHeaders[strtolower(trim($header[0]))][] = trim($header[1]);

                return $len;
            }
        );

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            //TODO log CURL error: curl_error($ch)
            echo curl_error($ch);
        }
        //TODO log CURL info curl_getinfo($ch)

        curl_close($ch);

        return [$response, $responseHeaders];
    }

    public static function getCookieByName($_cookiesString, $_cookieName): string
    {
        if (preg_match("~" . $_cookieName . "=(.+?);~", $_cookiesString, $matches)) {
            return $matches[1];
        } else {
            throw new \RuntimeException("getCookieByName error");
        }
    }
}