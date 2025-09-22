<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\widgets;

class MapSizeWidget extends \ImageSize
{
    /**
     * Trim values.
     */
    protected function validator($varInput)
    {
        $varInput[0] = $varInput[0] ? (int) $varInput[0] : '';
        $varInput[1] = $varInput[1] ? (int) $varInput[1] : '';

        return $varInput;
    }
}
