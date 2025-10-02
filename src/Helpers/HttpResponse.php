<?php
declare(strict_types=1);

namespace Modular\Helpers;


class HttpResponse 
{
    /**
     * Sets a custom HTTP status code for the response.
     *
     * @param int $statusCode The HTTP status code to set.
     * @return void
     */
    public static function setStatusCode(int $statusCode): void
    {
        if ($statusCode < 100 || $statusCode > 599) {
            throw new \InvalidArgumentException("Invalid HTTP status code.");
        }

        http_response_code($statusCode);
    }

    /**
     * Adds a custom header to the response.
     *
     * @param string      $name    The name of the header (e.g., "Content-Type").
     * @param string|null $value   The value of the header. If null, only the header name is sent.
     * @param bool        $replace Whether to replace an existing header of the same name (default: true).
     * @return void
     */
    public static function setHeader(string $name, ?string $value = null, bool $replace = true): void
    {
        if ($value === null) {
            header($name, $replace);
        } else {
            header("$name: $value", $replace);
        }
    }

    /**
     * Sets a cookie in the client's browser.
     */
    public static function setCookie(
        string $name,
        string $value,
        int $expire = 3600,
        string $path = '/',
        string $domain = '',
        bool $secure = false,
        bool $httpOnly = true
    ): void {
        setcookie($name, $value, time() + $expire, $path, $domain, $secure, $httpOnly);
    }

    /**
     * Deletes a cookie by setting its expiration time to the past.
     */
    public static function deleteCookie(string $name, string $path = '/', string $domain = ''): void
    {
        self::setCookie($name, '', -3600, $path, $domain);
    }

    /**
     * Redirects to a specified URL with an optional status code.
     */
    public static function redirect(string $url, int $statusCode = 302): void
    {
        self::setStatusCode($statusCode);
        self::setHeader("Location", $url);
        exit;
    }

    /**
     * Sends a JSON response with the specified data.
     */
    public static function sendJsonResponse($data, int $statusCode = 200): void
    {
        self::setStatusCode($statusCode);
        self::setHeader('Content-Type', 'application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Sends an XML response with the specified data.
     */
    public static function sendXmlResponse(array $data, int $statusCode = 200): void
    {
        self::setStatusCode($statusCode);
        self::setHeader('Content-Type', 'application/xml; charset=UTF-8');
        
        $xml = new \SimpleXMLElement('<root/>');
        self::arrayToXml($data, $xml);
        
        echo $xml->asXML();
        exit;
    }

    /**
     * Sends an HTML response with the specified content.
     */
    public static function sendHtmlResponse(string $content, int $statusCode = 200): void
    {
        self::setStatusCode($statusCode);
        self::setHeader('Content-Type', 'text/html; charset=UTF-8');
        echo $content;
        exit;
    }

    /**
     * Handles content negotiation by checking the Accept header.
     * Sends JSON, XML, or HTML based on the client's preference.
     */
    public static function respondWithNegotiatedContent($data, int $statusCode = 200): void
    {
        // Retrieve the Accept header (default to JSON if not found)
        $accept = $_SERVER['HTTP_ACCEPT'] ?? 'application/json';

        if (strpos($accept, 'application/json') !== false) {
            self::sendJsonResponse($data, $statusCode);
        } elseif (strpos($accept, 'application/xml') !== false) {
            // If $data is not an array, wrap it in an array.
            $xmlData = is_array($data) ? $data : ['data' => $data];
            self::sendXmlResponse($xmlData, $statusCode);
        } elseif (strpos($accept, 'text/html') !== false) {
            $htmlContent = self::convertDataToHtml($data);
            self::sendHtmlResponse($htmlContent, $statusCode);
        } else {
            // Default to JSON if no match is found.
            self::sendJsonResponse($data, $statusCode);
        }
    }

    /**
     * Converts the data into an HTML string representation.
     */
    private static function convertDataToHtml($data): string
    {
        if (is_array($data)) {
            $html = '<html><body><table border="1"><tr><th>Key</th><th>Value</th></tr>';
            foreach ($data as $key => $value) {
                $html .= "<tr><td>" . htmlspecialchars((string)$key) . "</td><td>" . htmlspecialchars((string)$value) . "</td></tr>";
            }
            $html .= '</table></body></html>';
            return $html;
        }
        return '<html><body>' . htmlspecialchars((string)$data) . '</body></html>';
    }

    /**
     * Recursively converts an array into an XML structure.
     */
    private static function arrayToXml(array $data, \SimpleXMLElement $xmlElement): void
    {
        foreach ($data as $key => $value) {
            // Ensure valid XML element names.
            $keyName = is_numeric($key) ? "item" : $key;
            if (is_array($value)) {
                $subnode = $xmlElement->addChild($keyName);
                self::arrayToXml($value, $subnode);
            } else {
                $xmlElement->addChild($keyName, htmlspecialchars((string)$value));
            }
        }
    }
}
