<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\widgets;

use Contao\ImageSize;

class MapSizeWidget extends ImageSize
{
    /**
     * Trim values.
     */
    #[\Override]
    protected function validator($varInput)
    {
        $varInput[0] = $varInput[0] ? (int) $varInput[0] : '';
        $varInput[1] = $varInput[1] ? (int) $varInput[1] : '';

        return $varInput;
    }
}
