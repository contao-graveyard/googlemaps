<?php

declare(strict_types=1);

use Contao\ArrayUtil;
use ContaoGraveyard\GoogleMapsBundle\Model\ElementModel;
use ContaoGraveyard\GoogleMapsBundle\Model\MapModel;
use ContaoGraveyard\GoogleMapsBundle\Widget\CoordinatesWizard;
use ContaoGraveyard\GoogleMapsBundle\Widget\MapSizeWidget;

ArrayUtil::arrayInsert($GLOBALS['BE_MOD']['content'], count($GLOBALS['BE_MOD']['content']), [
    'dlh_googlemaps' => [
        'tables' => ['tl_dlh_googlemaps', 'tl_dlh_googlemaps_elements'],
        'icon' => 'bundles/contaograveyardgooglemaps/icons/icon.gif',
        'stylesheet' => 'bundles/contaograveyardgooglemaps/backend/css/backend.css',
        'list' => [CoordinatesWizard::class, 'importList'],
    ],
]);

$GLOBALS['FE_MOD']['miscellaneous']['dlh_googlemaps'] = \ContaoGraveyard\GoogleMapsBundle\ModuleMap::class;
$GLOBALS['TL_CTE']['media']['dlh_googlemaps'] = \ContaoGraveyard\GoogleMapsBundle\ContentMap::class;

$GLOBALS['BE_FFL']['mapSize'] = MapSizeWidget::class;

$GLOBALS['TL_MODELS']['tl_dlh_googlemaps'] = MapModel::class;
$GLOBALS['TL_MODELS']['tl_dlh_googlemaps_elements'] = ElementModel::class;

$GLOBALS['TL_PERMISSIONS'][] = 'dlh_googlemapss';
$GLOBALS['TL_PERMISSIONS'][] = 'dlh_googlemapsp';

// Refreshing
$GLOBALS['TL_CONFIG']['dlh_googlemaps']['refresh'] = ['toggler', 'tabs'];

// Cookie days
$GLOBALS['TL_CONFIG']['dlh_googlemaps']['cookiedays'] = 365 * 86400; // days * sec/day
