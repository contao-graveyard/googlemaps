<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;

$GLOBALS['TL_DCA']['tl_user_group']['fields']['dlh_googlemapss'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_user']['dlh_googlemapss'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'foreignKey' => 'tl_dlh_googlemaps.title',
    'eval' => [
        'multiple' => true,
    ],
    'sql' => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_user_group']['fields']['dlh_googlemapsp'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_user']['dlh_googlemapsp'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'options' => ['create', 'delete'],
    'reference' => &$GLOBALS['TL_LANG']['MSC'],
    'eval' => [
        'multiple' => true,
    ],
    'sql' => 'blob NULL',
];

PaletteManipulator::create()
    ->addLegend('dlh_googlemaps_legend', 'formp', PaletteManipulator::POSITION_AFTER)
    ->addField(['dlh_googlemapss', 'dlh_googlemapsp'], 'dlh_googlemaps_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('extend', 'tl_user_group')
    ->applyToPalette('custom', 'tl_user_group')
;
