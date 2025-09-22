<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle;

use Contao\Config;
use Contao\Input;
use Contao\Message;

class GeoCode
{
    /**
     * Get instance.
     *
     * @return object
     */
    protected static GeoCode|null $instance = null;

    public static function getInstance(): self
    {
        if (!self::$instance instanceof self)
        {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Get geo coordinates from an address.
     *
     * @throws \Exception
     */
    public static function getCoordinates($strAddress, string $strCountry = 'de', string $strLang = 'de', $key = null): string
    {
        if ($key === null)
        {
            $key = Config::get('dlh_googlemaps_apikey');
        }

        if ($strAddress)
        {
            $arrCoords = self::getInstance()->geoCode($strAddress, null, $strLang, $strCountry);

            if ($arrCoords)
            {
                $strValue = $arrCoords['lat'] . ',' . $arrCoords['lng'];
            }
            elseif (\function_exists('curl_init'))
            {
                $strValue = self::geoCodeCurl($strAddress, $strCountry, $key);
            }
        }

        return $strValue === ',' ? '' : $strValue;
    }

    /**
     * Provides a method that can be used for determining coordinates for a given address
     * via DCA-callback in other modules, e.g. metamodels.
     */
    public function callbackCoordinates(): string
    {
        $strAction = $GLOBALS['dlh_geocode']['address']['fieldformat']['action'];
        $strIdParam = $GLOBALS['dlh_geocode']['address']['fieldformat']['name'];

        $arrAddress = [];

        foreach ($GLOBALS['dlh_geocode']['address']['fields_address'] as $strField)
        {
            if ($strIdParam)
            {
                if (!Input::$strAction($strIdParam))
                {
                    // how Metamodels do it on creation, otherwise save twice to get coords
                    $arrAddress[] = Input::get('act') === 'create' ? Input::post(\sprintf($strField, 'b')) : '';
                }
                else
                {
                    $arrAddress[] = Input::post(\sprintf($strField, Input::$strAction($strIdParam)));
                }
            }
            else
            {
                $arrAddress[] = Input::post($strField);
            }
        }

        if (trim(implode('', $arrAddress)) === '' || trim(implode('', $arrAddress)) === '0')
        {
            return Input::post(\sprintf($GLOBALS['dlh_geocode']['address']['field_geocode'], Input::$strAction($strIdParam)));
        }

        $strAddress = vsprintf($GLOBALS['dlh_geocode']['address']['format'], $arrAddress);
        $strCountry = $GLOBALS['dlh_geocode']['address']['field_country'];
        $strLang = $GLOBALS['dlh_geocode']['address']['field_language'];

        return self::getCoordinates($strAddress, $strCountry, $strLang);
    }

    /**
     * Get geo coordinates from address, thanks to Oliver Hoff <oliver@hofff.com>.
     *
     * @param array  $varAddress
     * @param bool   $blnReturnAll
     * @param string $strLang
     * @param string $strRegion
     *
     * @return bool|array
     */
    protected function geoCode($varAddress, $blnReturnAll = false, $strLang = 'de', $strRegion = 'de', array|null $arrBounds = null, $key = null): null
    {
        return null;
    }

    /**
     * Get geo coordinates from address by CURL as fallback.
     *
     * @throws \Exception
     */
    protected static function geoCodeCurl(string $strAddress, string $strCountry, string|null $key = null): string
    {
        $strGeoURL = 'https://maps.googleapis.com/maps/api/geocode/xml?address=' . str_replace(' ', '+', $strAddress) . ($strCountry !== '' && $strCountry !== '0' ? '&region=' . $strCountry : '');

        if ($key !== null)
        {
            $strGeoURL .= '&key=' . $key;
        }

        $curl = curl_init();
        if ($curl && (curl_setopt($curl, CURLOPT_URL, $strGeoURL) && curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1) && curl_setopt($curl, CURLOPT_HEADER, 0)))
        {
            $curlVal = curl_exec($curl);
            curl_close($curl);
            $xml = new \SimpleXMLElement($curlVal);
            if ($xml)
            {
                self::errorHandler($xml->status, $xml->error_message);
                $strValue = $xml->result->geometry->location->lat . ',' . $xml->result->geometry->location->lng;
            }
        }

        return $strValue === ',' ? '' : $strValue;
    }

    /**
     * handle the Google Maps API error states and show them in the backend.
     */
    protected static function errorHandler(string|null $strStatus, string|null $strMessage): void
    {
        if ($strStatus === null || $strStatus === '' || $strStatus === '0' || $strStatus === 'OK')
        {
            return;
        }

        $arrErrorMessages = ['ZERO_RESULTS', 'OVER_QUERY_LIMIT', 'REQUEST_DENIED', 'INVALID_REQUEST'];

        if (\in_array($strStatus, $arrErrorMessages, true))
        {
            Message::addError($strStatus . ($strMessage !== null && $strMessage !== '' && $strMessage !== '0' ? ' (' . $strMessage . ')' : ''));
        }
    }
}
