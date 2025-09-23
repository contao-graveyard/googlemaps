<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\Controller\FrontendModule;

use Contao\BackendTemplate;
use Contao\Config;
use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\FrontendTemplate;
use Contao\ModuleModel;
use Contao\PageModel;
use Contao\StringUtil;
use Contao\System;
use Contao\Template;
use ContaoGraveyard\GoogleMapsBundle\GoogleMap;
use ContaoGraveyard\GoogleMapsBundle\Model\MapModel;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(
    type: 'dlh_googlemaps',
    category: 'miscellaneous',
    template: 'mod_dlh_googlemaps_default',
)]
class GoogleMapsController extends AbstractFrontendModuleController
{
    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        if (System::getContainer()->get('contao.routing.scope_matcher')->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest() ?? Request::create(''))) {
            $objMap = MapModel::findById($model->dlh_googlemap);

            $template = new BackendTemplate('be_wildcard');

            $template->wildcard = '### ' . mb_strtoupper((string) $GLOBALS['TL_LANG']['FMD']['dlh_googlemaps'][0]) . ' ###';
            $template->title = $model->headline;
            $template->id = $model->dlh_googlemap;
            $template->link = $objMap->title;
            $template->href = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $model->id;

            return $template->getResponse();
        }

        $this->parse($template, $model);

        return $template->getResponse();
    }

    /**
     * Generate the module.
     */
    protected function parse(Template &$template, ModuleModel $model): void
    {
        global $objPage;

        $key = null;

        if (($objRootPage = PageModel::findById($objPage->rootId)) !== null) {
            $key = $objRootPage->dlh_googlemaps_apikey;
        }

        if (!$key) {
            $key = Config::get('dlh_googlemaps_apikey');
        }

        // Contao framework sets images to max-width 100%, which collides with Google's CSS
        if (!$model->dlh_googlemap_nocss) {
            GoogleMap::CssInjection();
        }

        // get the map data
        $arrParams =
        [
            'mapSize' => StringUtil::deserialize($model->dlh_googlemap_size),
            'zoom' => $model->dlh_googlemap_zoom,
            'protected' => $model->dlh_googlemap_protected,
            'privacy' => $model->dlh_googlemap_privacy,
        ];

        $arrMap = GoogleMap::getMapData($model->dlh_googlemap, $objPage->outputFormat, $arrParams);

        // static map
        if ($model->dlh_googlemap_static) {
            $template = new FrontendTemplate('mod_dlh_googlemapsstatic');

            if ($model->dlh_googlemap_url) {
                $arrMap['staticMap'] = '<a href="' . $model->dlh_googlemap_url . '"' . ($model->dlh_googlemap_rel ? ($objPage->outputFormat === 'html5' ? ' data-lightbox="' : ' rel="') . $model->dlh_googlemap_rel . '"' : '') . ' title="' . addslashes($model->dlh_googlemap_linkTitle) . '"' . ($model->dlh_googlemap_target ? ' onclick="window.open(this.href); return false;"' : '') . '>' . $arrMap['staticMap'] . '</a>';
            }
        }
        // dynamic map
        else {
            if ($model->dlh_googlemap_template && $model->dlh_googlemap_template !== 'mod_dlh_googlemaps_default') {
                $template = new FrontendTemplate($model->dlh_googlemap_template);
            }

            if ($arrMap['useClusterer']) {
                $GLOBALS['TL_JAVASCRIPT'][] = 'system/modules/dlh_googlemaps/assets/js-marker-clusterer-gh-pages/src/markerclusterer.js';
                $arrMap['clusterImg'] = $arrMap['clustererImg'] ?: 'system/modules/dlh_googlemaps/assets/js-marker-clusterer-gh-pages/images';
            }
        }

        $template->map = $arrMap;
        $template->tabs = $model->dlh_googlemap_tabs;

        $template->labels = $GLOBALS['TL_LANG']['dlh_googlemaps']['labels'];
    }
}
