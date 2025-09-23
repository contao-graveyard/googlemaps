<?php

declare(strict_types=1);

use Contao\Backend;
use Contao\DataContainer;
use Contao\Image;
use Contao\StringUtil;
use Contao\System;
use ContaoGraveyard\GoogleMapsBundle\Model\MapModel;

$GLOBALS['TL_DCA']['tl_content']['palettes']['__selector__'][] = 'dlh_googlemap_static';
$GLOBALS['TL_DCA']['tl_content']['palettes']['__selector__'][] = 'dlh_googlemap_protected';
$GLOBALS['TL_DCA']['tl_content']['palettes']['dlh_googlemaps'] = '{type_legend},type,headline;{map_legend},dlh_googlemap,dlh_googlemap_size,dlh_googlemap_zoom,dlh_googlemap_protected,dlh_googlemap_static,dlh_googlemap_nocss,dlh_googlemap_tabs;{template_legend:collapsed},dlh_googlemap_template;{protected_legend:collapsed},protected;{expert_legend:collapsed},guests,cssID,space;{invisible_legend:collapsed},invisible,start,stop';

$GLOBALS['TL_DCA']['tl_content']['subpalettes']['dlh_googlemap_static'] = 'dlh_googlemap_url,target,linkTitle,rel';
$GLOBALS['TL_DCA']['tl_content']['subpalettes']['dlh_googlemap_protected'] = 'dlh_googlemap_privacy';

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap'],
    'exclude' => true,
    'inputType' => 'radio',
    'foreignKey' => 'tl_dlh_googlemaps.title',
    'eval' => [
        'mandatory' => true,
    ],
    'sql' => "int(10) unsigned NOT NULL default '0'",
    'options_callback' => ['tl_content_dlh_googlemaps', 'mapOptions'],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_template'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_template'],
    'default' => 'ce_dlh_googlemaps_default',
    'exclude' => true,
    'inputType' => 'select',
    'options_callback' => ['tl_content_dlh_googlemaps', 'getTemplates'],
    'eval' => [
        'tl_class' => 'w50',
    ],
    'sql' => "varchar(64) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_zoom'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_zoom'],
    'exclude' => true,
    'inputType' => 'select',
    'options' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20'],
    'default' => '10',
    'eval' => [
        'includeBlankOption' => true,
        'tl_class' => 'w50',
    ],
    'sql' => "int(10) unsigned NOT NULL default '10'",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_size'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_size'],
    'exclude' => true,
    'inputType' => 'imageSize',
    'options' => ['proportional', 'box'],
    'reference' => &$GLOBALS['TL_LANG']['MSC'],
    'eval' => [
        'includeBlankOption' => true,
        'rgxp' => 'digit',
        'nospace' => true,
        'helpwizard' => false,
        'tl_class' => 'w50 clr',
    ],
    'default' => serialize([16, 9, 'proportional']),
    'sql' => "varchar(128) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_static'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_static'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'eval' => [
        'submitOnChange' => true,
        'tl_class' => 'clr',
    ],
    'sql' => "char(1) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_nocss'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_nocss'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'eval' => [
        'tl_class' => 'clr',
    ],
    'sql' => "char(1) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_tabs'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_tabs'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'eval' => [
        'tl_class' => 'clr',
    ],
    'sql' => "char(1) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_url'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_url'],
    'exclude' => true,
    'search' => true,
    'inputType' => 'text',
    'eval' => [
        'rgxp' => 'url',
        'decodeEntities' => true,
        'maxlength' => 255,
        'dcaPicker' => true,
        'fieldType' => 'radio',
        'tl_class' => 'w50 wizard',
    ],
    'sql' => "varchar(255) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_protected'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_protected'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'default' => '',
    'eval' => [
        'submitOnChange' => true,
        'tl_class' => 'clr',
    ],
    'sql' => "char(1) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dlh_googlemap_privacy'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_content']['dlh_googlemap_privacy'],
    'exclude' => true,
    'search' => true,
    'inputType' => 'textarea',
    'eval' => [
        'rte' => 'tinyMCE',
        'helpwizard' => true,
    ],
    'explanation' => 'insertTags',
    'sql' => 'text NULL',
];

class tl_content_dlh_googlemaps extends Backend
{
    public function getTemplates(): array
    {
        return $this->getTemplateGroup('ce_dlh_googlemaps_');
    }

    public function mapOptions(DataContainer $dc): array
    {
        $return = [];

        $objMaps = MapModel::findAll();

        if (!$objMaps) {
            return [];
        }

        $router = System::getContainer()->get('router');

        while ($objMaps->next()) {
            $return[$objMaps->id] = sprintf('%s <a href="%s">%s</a>', $objMaps->title, StringUtil::specialcharsUrl($router->generate('contao_backend', [
                'do' => 'dlh_googlemaps',
                'act' => 'edit',
                'id' => $objMaps->id,
            ])), Image::getHtml('edit.svg', $objMaps->title));
        }

        return $return;
    }
}
