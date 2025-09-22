<?php

declare(strict_types=1);

$GLOBALS['TL_DCA']['tl_user']['palettes']['extend'] = str_replace('formp;', 'formp;{dlh_googlemaps_legend},dlh_googlemapss,dlh_googlemapsp;', (string) $GLOBALS['TL_DCA']['tl_user']['palettes']['extend']);
$GLOBALS['TL_DCA']['tl_user']['palettes']['custom'] = str_replace('formp;', 'formp;{dlh_googlemaps_legend},dlh_googlemapss,dlh_googlemapsp;', (string) $GLOBALS['TL_DCA']['tl_user']['palettes']['custom']);

$GLOBALS['TL_DCA']['tl_user']['fields']['dlh_googlemapss'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_user']['dlh_googlemapss'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'foreignKey' => 'tl_dlh_googlemaps.title',
    'eval' => [
        'multiple' => true,
    ],
    'sql' => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_user']['fields']['dlh_googlemapsp'] = [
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
