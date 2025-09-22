<?php

declare(strict_types=1);

/*
 * Extend default palette
 */
$GLOBALS['TL_DCA']['tl_page']['palettes']['root'] = str_replace('{global_legend', '{dlh_googlemaps_legend},dlh_googlemaps_apikey,dlh_googlemaps_protected;{global_legend', $GLOBALS['TL_DCA']['tl_page']['palettes']['root']);

/**
 * Add fields to tl_page.
 */
$arrFields = [
    'dlh_googlemaps_apikey' => [
        'label' => &$GLOBALS['TL_LANG']['tl_page']['dlh_googlemaps_apikey'],
        'exclude' => true,
        'inputType' => 'text',
        'eval' => [
            'maxlength' => 64,
            'rgxp' => 'alnum',
        ],
        'sql' => "varchar(64) NOT NULL default ''",
    ],
];

$GLOBALS['TL_DCA']['tl_page']['fields'] = array_merge($GLOBALS['TL_DCA']['tl_page']['fields'], $arrFields);
