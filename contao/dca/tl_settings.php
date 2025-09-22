<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;

$GLOBALS['TL_DCA']['tl_settings']['fields']['dlh_googlemaps_apikey'] = [
    'dlh_googlemaps_apikey' => [
        'label' => &$GLOBALS['TL_LANG']['tl_settings']['dlh_googlemaps_apikey'],
        'exclude' => true,
        'inputType' => 'text',
        'eval' => [
            'maxlength' => 64,
            'rgxp' => 'alnum',
        ],
        'sql' => "varchar(64) NOT NULL default ''",
    ],
];

PaletteManipulator::create()
    ->addLegend('dlh_googlemaps_legend', 'chmod_legend', PaletteManipulator::POSITION_BEFORE)
    ->addField('dlh_googlemaps_apikey', 'dlh_googlemaps_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('default', 'tl_settings')
;
