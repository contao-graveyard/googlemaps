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
 * Add back end modules
 */

array_insert(
    $GLOBALS['BE_MOD']['content'],
    count($GLOBALS['BE_MOD']['content']), [
        'dlh_googlemaps' => [
            'tables' => ['tl_dlh_googlemaps', 'tl_dlh_googlemaps_elements'],
            'icon' => 'system/modules/dlh_googlemaps/assets/icon.gif',
            'stylesheet' => 'system/modules/dlh_googlemaps/assets/backend.css',
            'list' => ['dlhCoordsWizard', 'importList'],
        ],
],
);

/*
 * Add modules
 */

array_insert(
    $GLOBALS['FE_MOD']['miscellaneous'],
    count($GLOBALS['FE_MOD']['miscellaneous']),
        [
            'dlh_googlemaps' => 'delahaye\googlemaps\ModuleMap',
    ],
);

/*
 * Add content elements
 */

array_insert(
    $GLOBALS['TL_CTE']['media'],
    count($GLOBALS['TL_CTE']['media']),
        [
            'dlh_googlemaps' => 'delahaye\googlemaps\ContentMap',
    ],
);

/*
 * Backend form fields
 */
$GLOBALS['BE_FFL']['mapSize'] = 'ContaoGraveyard\GoogleMapsBundle\widgets\MapSizeWidget';

/*
 * Register models
 */

$GLOBALS['TL_MODELS']['tl_dlh_googlemaps'] = '\\delahaye\\googlemaps\\MapModel';
$GLOBALS['TL_MODELS']['tl_dlh_googlemaps_elements'] = '\\delahaye\\googlemaps\\ElementModel';

/*
 * Add permissions
 */
$GLOBALS['TL_PERMISSIONS'][] = 'dlh_googlemapss';
$GLOBALS['TL_PERMISSIONS'][] = 'dlh_googlemapsp';

/*
 * Refreshing
 */
$GLOBALS['TL_CONFIG']['dlh_googlemaps']['refresh'] = ['toggler', 'tabs'];

/*
 * cookie days
 */
$GLOBALS['TL_CONFIG']['dlh_googlemaps']['cookiedays'] = 365 * 86400; // days * sec/day
