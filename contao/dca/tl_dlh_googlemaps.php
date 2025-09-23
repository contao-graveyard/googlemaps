<?php

declare(strict_types=1);

use Contao\Backend;
use Contao\BackendUser;
use Contao\Config;
use Contao\Database;
use Contao\DataContainer;
use Contao\DC_Table;
use Contao\Image;
use Contao\StringUtil;
use Contao\System;
use ContaoGraveyard\GoogleMapsBundle\GeoCode;

$GLOBALS['TL_DCA']['tl_dlh_googlemaps'] = [
    // Config
    'config' => [
        'dataContainer' => DC_Table::class,
        'ctable' => ['tl_dlh_googlemaps_elements'],
        'switchToEdit' => true,
        'enableVersioning' => true,
        'oncreate_callback' => [
            ['tl_dlh_googlemaps', 'adjustPermissions'],
        ],
        'oncopy_callback' => [
            ['tl_dlh_googlemaps', 'adjustPermissions'],
        ],
        'sql' => [
            'keys' => [
                'id' => 'primary',
            ],
        ],
    ],

    // List
    'list' => [
        'sorting' => [
            'mode' => DataContainer::MODE_SORTED,
            'fields' => ['title'],
            'flag' => DataContainer::SORT_INITIAL_LETTER_ASC,
            'panelLayout' => 'filter;search,limit',
        ],
        'label' => [
            'fields' => ['title'],
            'format' => '%s',
            'label_callback' => ['tl_dlh_googlemaps', 'listRecords'],
        ],
        'global_operations' => [
            'all' => [
                'label' => &$GLOBALS['TL_LANG']['MSC']['all'],
                'href' => 'act=select',
                'class' => 'header_edit_all',
                'attributes' => 'onclick="Backend.getScrollOffset();" accesskey="e"',
            ],
        ],
        'operations' => [
            'edit' => [
                'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['edit'],
                'href' => 'table=tl_dlh_googlemaps_elements',
                'icon' => 'edit.gif',
                'attributes' => 'class="contextmenu"',
            ],
            'editheader' => [
                'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['editheader'],
                'href' => 'act=edit',
                'icon' => 'header.gif',
                'button_callback' => ['tl_dlh_googlemaps', 'editHeader'],
                'attributes' => 'class="edit-header"',
            ],
            'copy' => [
                'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['copy'],
                'href' => 'act=copy',
                'icon' => 'copy.gif',
            ],
            'delete' => [
                'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['delete'],
                'href' => 'act=delete',
                'icon' => 'delete.gif',
                'attributes' => 'onclick="if (!confirm(\'' . ($GLOBALS['TL_LANG']['MSC']['deleteConfirm'] ?? null) . '\')) return false; Backend.getScrollOffset();"',
            ],
            'show' => [
                'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['show'],
                'href' => 'act=show',
                'icon' => 'show.gif',
            ],
        ],
    ],

    // Palettes
    'palettes' => [
        '__selector__' => [
            'useMapTypeControl',
            'useZoomControl',
            'usePanControl',
            'useRotateControl',
            'useScaleControl',
            'useStreetViewControl',
            'useOverviewMapControl',
            'useClusterer',
        ],
        'default' => '{title_legend},title,geocoderAddress,geocoderCountry,center,mapSize,zoom;{maptype_legend:collapsed},mapTypeId,mapTypesAvailable,disableDoubleClickZoom,draggable,scrollwheel,staticMapNoscript,useClusterer;{maptypecontrols_legend:collapsed},useMapTypeControl;{zoomcontrol_legend:collapsed},useZoomControl;{rotatecontrol_legend:collapsed},useRotateControl;{pancontrol_legend:collapsed},usePanControl;{scalecontrol_legend:collapsed},useScaleControl;{streetviewcontrol_legend:collapsed},useStreetViewControl;{overviewmapcontrol_legend:collapsed},useOverviewMapControl;{parameter_legend:collapsed},parameter,moreParameter',
    ],

    // Subpalettes
    'subpalettes' => [
        'useMapTypeControl' => 'mapTypeControlStyle,mapTypeControlPos',
        'useZoomControl' => 'zoomControlStyle,zoomControlPos',
        'useRotateControl' => 'rotateControlStyle,rotateControlPos',
        'usePanControl' => 'panControlStyle,panControlPos',
        'useScaleControl' => 'scaleControlPos',
        'useStreetViewControl' => 'streetViewControlPos',
        'useClusterer' => 'clustererImg',
    ],

    // Fields
    'fields' => [
        'id' => [
            'sql' => 'int(10) unsigned NOT NULL auto_increment',
        ],
        'tstamp' => [
            'sql' => "int(10) unsigned NOT NULL default '0'",
        ],
        'title' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['title'],
            'exclude' => true,
            'search' => true,
            'inputType' => 'text',
            'eval' => [
                'mandatory' => true,
                'maxlength' => 255,
            ],
            'sql' => "varchar(255) NOT NULL default ''",
        ],
        'center' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['center'],
            'exclude' => true,
            'search' => true,
            'inputType' => 'text',
            'eval' => [
                'maxlength' => 64,
                'tl_class' => 'w50',
            ],
            'sql' => "varchar(64) NOT NULL default ''",
            'save_callback' => [
                ['tl_dlh_googlemaps', 'generateCoords'],
            ],
        ],
        'geocoderAddress' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['geocoderAddress'],
            'exclude' => true,
            'search' => true,
            'inputType' => 'text',
            'eval' => [
                'maxlength' => 255,
                'tl_class' => 'w50',
            ],
            'sql' => "varchar(255) NOT NULL default ''",
        ],
        'geocoderCountry' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['geocoderCountry'],
            'exclude' => true,
            'filter' => true,
            'sorting' => true,
            'inputType' => 'select',
            'options_callback' => static fn () => array_change_key_case(System::getContainer()->get('contao.intl.countries')->getCountries()),
            'eval' => [
                'includeBlankOption' => true,
                'tl_class' => 'w50',
            ],
            'sql' => "varchar(2) NOT NULL default 'de'",
        ],
        'mapSize' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['mapSize'],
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
        ],
        'zoom' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['zoom'],
            'exclude' => true,
            'inputType' => 'select',
            'options' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20'],
            'default' => '10',
            'eval' => [
                'mandatory' => true,
                'tl_class' => 'w50',
            ],
            'sql' => "int(10) unsigned NOT NULL default '10'",
        ],
        'mapTypeId' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['mapTypeId'],
            'exclude' => true,
            'filter' => true,
            'inputType' => 'select',
            'options' => ['HYBRID', 'ROADMAP', 'SATELLITE', 'TERRAIN'],
            'default' => 'ROADMAP',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'mandatory' => true,
            ],
            'sql' => "varchar(16) NOT NULL default 'ROADMAP'",
        ],
        'mapTypesAvailable' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['mapTypesAvailable'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'options' => ['HYBRID', 'ROADMAP', 'SATELLITE', 'TERRAIN'],
            'default' => serialize(['HYBRID', 'ROADMAP', 'SATELLITE', 'TERRAIN']),
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'mandatory' => true,
                'multiple' => true,
            ],
            'sql' => "varchar(255) NOT NULL default ''",
        ],
        'staticMapNoscript' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['staticMapNoscript'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'tl_class' => 'w50',
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'useClusterer' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['useClusterer'],
            'exclude' => true,
            'filter' => true,
            'default' => false,
            'inputType' => 'checkbox',
            'eval' => [
                'submitOnChange' => true,
                'tl_class' => 'clr m12',
            ],
            'sql' => "char(1) NOT NULL default ''",
        ],
        'clustererImg' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['clustererImg'],
            'exclude' => true,
            'search' => true,
            'inputType' => 'text',
            'eval' => [
                'mandatory' => false,
                'maxlength' => 255,
            ],
            'sql' => "varchar(255) NOT NULL default ''",
        ],
        'useMapTypeControl' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['useMapTypeControls'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'submitOnChange' => true,
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'mapTypeControlStyle' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['mapTypeControlStyle'],
            'exclude' => true,
            'inputType' => 'select',
            'options' => ['DEFAULT', 'DROPDOWN_MENU', 'HORIZONTAL_BAR'],
            'default' => 'DEFAULT',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'mandatory' => true,
            ],
            'sql' => "varchar(16) NOT NULL default 'DEFAULT'",
        ],
        'mapTypeControlPos' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['controlPos'],
            'exclude' => true,
            'inputType' => 'radioTable',
            'options' => [
                'TOP_LEFT',
                'TOP_CENTER',
                'TOP_RIGHT',
                'LEFT_TOP',
                'C1',
                'RIGHT_TOP',
                'LEFT_CENTER',
                'C2',
                'RIGHT_CENTER',
                'LEFT_BOTTOM',
                'C3',
                'RIGHT_BOTTOM',
                'BOTTOM_LEFT',
                'BOTTOM_CENTER',
                'BOTTOM_RIGHT',
            ],
            'default' => 'TOP_RIGHT',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'cols' => 3,
                'tl_class' => 'dlh_googlemaps_position',
            ],
            'sql' => "varchar(16) NOT NULL default 'TOP_RIGHT'",
        ],
        'useZoomControl' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['useZoomControl'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'submitOnChange' => true,
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'zoomControlStyle' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['zoomControlStyle'],
            'exclude' => true,
            'inputType' => 'select',
            'options' => ['ANDROID', 'DEFAULT', 'SMALL', 'ZOOM_PAN'],
            'default' => 'DEFAULT',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'mandatory' => true,
            ],
            'sql' => "varchar(16) NOT NULL default 'DEFAULT'",
        ],
        'zoomControlPos' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['controlPos'],
            'exclude' => true,
            'inputType' => 'radioTable',
            'options' => [
                'TOP_LEFT',
                'TOP_CENTER',
                'TOP_RIGHT',
                'LEFT_TOP',
                'C1',
                'RIGHT_TOP',
                'LEFT_CENTER',
                'C2',
                'RIGHT_CENTER',
                'LEFT_BOTTOM',
                'C3',
                'RIGHT_BOTTOM',
                'BOTTOM_LEFT',
                'BOTTOM_CENTER',
                'BOTTOM_RIGHT',
            ],
            'default' => 'TOP_LEFT',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'cols' => 3,
                'tl_class' => 'dlh_googlemaps_position',
            ],
            'sql' => "varchar(16) NOT NULL default 'TOP_LEFT'",
        ],
        'useRotateControl' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['useRotateControl'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'submitOnChange' => true,
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'rotateControlPos' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['controlPos'],
            'exclude' => true,
            'inputType' => 'radioTable',
            'options' => [
                'TOP_LEFT',
                'TOP_CENTER',
                'TOP_RIGHT',
                'LEFT_TOP',
                'C1',
                'RIGHT_TOP',
                'LEFT_CENTER',
                'C2',
                'RIGHT_CENTER',
                'LEFT_BOTTOM',
                'C3',
                'RIGHT_BOTTOM',
                'BOTTOM_LEFT',
                'BOTTOM_CENTER',
                'BOTTOM_RIGHT',
            ],
            'default' => 'TOP_LEFT',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'cols' => 3,
                'tl_class' => 'dlh_googlemaps_position',
            ],
            'sql' => "varchar(16) NOT NULL default 'TOP_LEFT'",
        ],
        'usePanControl' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['usePanControl'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'submitOnChange' => true,
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'panControlPos' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['controlPos'],
            'exclude' => true,
            'inputType' => 'radioTable',
            'options' => [
                'TOP_LEFT',
                'TOP_CENTER',
                'TOP_RIGHT',
                'LEFT_TOP',
                'C1',
                'RIGHT_TOP',
                'LEFT_CENTER',
                'C2',
                'RIGHT_CENTER',
                'LEFT_BOTTOM',
                'C3',
                'RIGHT_BOTTOM',
                'BOTTOM_LEFT',
                'BOTTOM_CENTER',
                'BOTTOM_RIGHT',
            ],
            'default' => 'TOP_LEFT',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'cols' => 3,
                'tl_class' => 'dlh_googlemaps_position',
            ],
            'sql' => "varchar(16) NOT NULL default 'TOP_LEFT'",
        ],
        'useStreetViewControl' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['useStreetViewControl'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'submitOnChange' => true,
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'streetViewControlPos' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['controlPos'],
            'exclude' => true,
            'inputType' => 'radioTable',
            'options' => [
                'TOP_LEFT',
                'TOP_CENTER',
                'TOP_RIGHT',
                'LEFT_TOP',
                'C1',
                'RIGHT_TOP',
                'LEFT_CENTER',
                'C2',
                'RIGHT_CENTER',
                'LEFT_BOTTOM',
                'C3',
                'RIGHT_BOTTOM',
                'BOTTOM_LEFT',
                'BOTTOM_CENTER',
                'BOTTOM_RIGHT',
            ],
            'default' => 'TOP_LEFT',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'cols' => 3,
                'tl_class' => 'dlh_googlemaps_position',
            ],
            'sql' => "varchar(16) NOT NULL default 'TOP_LEFT'",
        ],
        'disableDoubleClickZoom' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['disableDoubleClickZoom'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'tl_class' => 'w50',
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'scrollwheel' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['scrollwheel'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'tl_class' => 'w50',
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'draggable' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['draggable'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'tl_class' => 'w50',
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'useScaleControl' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['useScaleControl'],
            'exclude' => true,
            'inputType' => 'checkbox',
            'default' => '1',
            'eval' => [
                'submitOnChange' => true,
            ],
            'sql' => "char(1) NOT NULL default '1'",
        ],
        'scaleControlPos' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['controlPos'],
            'exclude' => true,
            'inputType' => 'radioTable',
            'options' => [
                'TOP_LEFT',
                'TOP_CENTER',
                'TOP_RIGHT',
                'LEFT_TOP',
                'C1',
                'RIGHT_TOP',
                'LEFT_CENTER',
                'C2',
                'RIGHT_CENTER',
                'LEFT_BOTTOM',
                'C3',
                'RIGHT_BOTTOM',
                'BOTTOM_LEFT',
                'BOTTOM_CENTER',
                'BOTTOM_RIGHT',
            ],
            'default' => 'BOTTOM_LEFT',
            'reference' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['references'],
            'eval' => [
                'cols' => 3,
                'tl_class' => 'dlh_googlemaps_position',
            ],
            'sql' => "varchar(16) NOT NULL default 'BOTTOM_LEFT'",
        ],
        'parameter' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['parameter'],
            'exclude' => true,
            'inputType' => 'textarea',
            'eval' => [
                'preserveTags' => true,
                'decodeEntities' => true,
                'class' => 'monospace',
                'rte' => 'ace',
                'helpwizard' => true,
            ],
            'explanation' => 'insertTags',
            'sql' => 'text NULL',
        ],
        'moreParameter' => [
            'label' => &$GLOBALS['TL_LANG']['tl_dlh_googlemaps']['moreParameter'],
            'exclude' => true,
            'inputType' => 'textarea',
            'eval' => [
                'preserveTags' => true,
                'decodeEntities' => true,
                'class' => 'monospace',
                'rte' => 'ace',
                'helpwizard' => true,
            ],
            'explanation' => 'insertTags',
            'sql' => 'text NULL',
        ],
    ],
];

class tl_dlh_googlemaps extends Backend
{
    /**
     * Import the back end user object.
     */
    public function __construct()
    {
        parent::__construct();
        $this->import(BackendUser::class, 'User');
    }

    public function adjustPermissions(): void
    {
        // The oncreate_callback passes $insertId as second argument
        if (func_num_args() == 4)
        {
            $insertId = func_get_arg(1);
        }

        $user = BackendUser::getInstance();

        if ($user->isAdmin)
        {
            return;
        }

        // Set root IDs
        if (empty($user->dlh_googlemapss) || !is_array($user->dlh_googlemapss))
        {
            $root = array(0);
        }
        else
        {
            $root = $user->dlh_googlemapss;
        }

        // The archive is enabled already
        if (in_array($insertId, $root))
        {
            return;
        }

        $db = Database::getInstance();

        $objSessionBag = System::getContainer()->get('request_stack')->getSession()->getBag('contao_backend');
        $arrNew = $objSessionBag->get('new_records');

        if (is_array($arrNew['tl_dlh_googlemaps']) && in_array($insertId, $arrNew['tl_dlh_googlemaps']))
        {
            // Add the permissions on group level
            if ($user->inherit != 'custom')
            {
                $objGroup = $db->execute("SELECT id, dlh_googlemapss, dlh_googlemapsp FROM tl_user_group WHERE id IN(" . implode(',', array_map('\intval', $user->groups)) . ")");

                while ($objGroup->next())
                {
                    $arrGoogleMapsp = StringUtil::deserialize($objGroup->dlh_googlemapsp);

                    if (is_array($arrGoogleMapsp) && in_array('create', $arrGoogleMapsp))
                    {
                        $arrGoogleMapss = StringUtil::deserialize($objGroup->dlh_googlemapss, true);
                        $arrGoogleMapss[] = $insertId;

                        $db->prepare("UPDATE tl_user_group SET dlh_googlemapss=? WHERE id=?")->execute(serialize($arrGoogleMapss), $objGroup->id);
                    }
                }
            }

            // Add the permissions on user level
            if ($user->inherit != 'group')
            {
                $objUser = $db
                    ->prepare("SELECT dlh_googlemapss, dlh_googlemapsp FROM tl_user WHERE id=?")
                    ->limit(1)
                    ->execute($user->id);

                $arrGoogleMapsp = StringUtil::deserialize($objUser->dlh_googlemapsp);

                if (is_array($arrGoogleMapsp) && in_array('create', $arrGoogleMapsp))
                {
                    $arrGoogleMapss = StringUtil::deserialize($objUser->dlh_googlemapss, true);
                    $arrGoogleMapss[] = $insertId;

                    $db->prepare("UPDATE tl_user SET dlh_googlemapss=? WHERE id=?")->execute(serialize($arrGoogleMapss), $user->id);
                }
            }

            // Add the new element to the user object
            $root[] = $insertId;
            $user->dlh_googlemapss = $root;
        }
    }

    /**
     * Return the edit header button.
     *
     * @param string $label
     * @param string $title
     * @param string $icon
     */
    public function editHeader(array $row, string $href, $label, $title, $icon, string $attributes): string
    {
        return $this->User->isAdmin || count(preg_grep('/^tl_dlh_googlemaps::/', $this->User->alexf)) > 0
            ? '<a href="' . $this->addToUrl($href . '&amp;id=' . $row['id']) . '" title="' . StringUtil::specialchars($title) . '"' . $attributes . '>' . Image::getHtml($icon, $label)
              . '</a> '
            : Image::getHtml(
                preg_replace('/\.gif$/i', '_.gif', (string) $icon),
            ) . ' ';
    }

    /**
     * Get geo coordinates from address.
     *
     * @param string $varValue
     *
     * @return string
     */
    public function generateCoords($varValue, DataContainer $dc): string
    {
        return $varValue ?: GeoCode::getCoordinates($dc->activeRecord->geocoderAddress, $dc->activeRecord->geocoderCountry, 'de');
    }

    /**
     * List records.
     */
    public function listRecords(array $arrRow): string
    {
        $return = '<strong>' . $arrRow['title'] . '</strong>';
        if ($arrRow['center'] && $arrRow['zoom'] && $arrRow['mapTypeId']) {
            $apikey = '&key=' . Config::get('dlh_googlemaps_apikey');

            $src = 'https://maps.google.com/maps/api/staticmap?center=' . $arrRow['center'] . $apikey . '&zoom=' . ($arrRow['zoom'] - 2) . '&maptype=' . strtolower(
                (string) $arrRow['mapTypeId'],
            ) . '&language=' . $GLOBALS['TL_LANGUAGE'] . '&size=300x150';
            $return .= '<div style="margin-top:5px;margin-bottom:20px;"><img src="' . $src . '" alt="" /></div>';
        }

        return $return;
    }
}
