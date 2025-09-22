<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\Model;

use Contao\Model;

/**
 * Reads and writes tl_dlh_googlemaps.
 */
class ElementModel extends Model
{
    /**
     * Table name.
     * @var string
     */
    protected static $strTable = 'tl_dlh_googlemaps_elements';
}
