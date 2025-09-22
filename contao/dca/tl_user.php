<?php

declare(strict_types=1);

/**
 * dlh_googlemaps
 * Extension for Contao Open Source CMS (contao.org).
 *
 * Copyright (c) 2014 de la Haye
 *
 * @see    http://delahaye.de
 * @license http://www.gnu.org/licenses/lgpl-3.0.html LGPL
 */

/*
 * Extend default palette
 */
$GLOBALS['TL_DCA']['tl_user']['palettes']['extend'] = str_replace('formp;', 'formp;{dlh_googlemaps_legend},dlh_googlemapss,dlh_googlemapsp;', $GLOBALS['TL_DCA']['tl_user']['palettes']['extend']);
$GLOBALS['TL_DCA']['tl_user']['palettes']['custom'] = str_replace('formp;', 'formp;{dlh_googlemaps_legend},dlh_googlemapss,dlh_googlemapsp;', $GLOBALS['TL_DCA']['tl_user']['palettes']['custom']);

/*
 * Add fields to tl_user_group
 */
$GLOBALS['TL_DCA']['tl_user']['fields']['dlh_googlemapss'] =
[
    'label' => &$GLOBALS['TL_LANG']['tl_user']['dlh_googlemapss'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'foreignKey' => 'tl_dlh_googlemaps.title',
    'eval' => [
        'multiple' => true,
    ],
    'sql' => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_user']['fields']['dlh_googlemapsp'] =
[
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
