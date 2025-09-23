<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\Controller\ContentElement;

use Contao\Config;
use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\FrontendTemplate;
use Contao\PageModel;
use Contao\StringUtil;
use Contao\System;
use Contao\Template;
use ContaoGraveyard\GoogleMapsBundle\GoogleMap;
use ContaoGraveyard\GoogleMapsBundle\Model\MapModel;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement(
    type: 'dlh_googlemaps',
    category: 'media',
    template: 'ce_dlh_googlemaps_default',
)]
class GoogleMapsController extends AbstractContentElementController
{
    protected function getResponse(Template $template, ContentModel $model, Request $request): Response
    {
        if (System::getContainer()->get('contao.routing.scope_matcher')->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest() ?? Request::create(''))) {
            // get map data
            $objMap = MapModel::findById($model->dlh_googlemap);

            return new Response('<h1>' . $objMap->title . '</h1>');
        }

        $this->parse($template, $model);

        return $template->getResponse();
    }

    protected function parse(Template &$template, ContentModel $model): void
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
        $arrParams = [
            'mapSize' => StringUtil::deserialize($model->dlh_googlemap_size),
            'zoom' => $model->dlh_googlemap_zoom,
            'protected' => $model->dlh_googlemap_protected,
            'privacy' => $model->dlh_googlemap_privacy,
        ];

        $arrMap = GoogleMap::getMapData($model->dlh_googlemap, $objPage->outputFormat, $arrParams);

        // static map
        if ($model->dlh_googlemap_static) {
            $template = new FrontendTemplate('ce_dlh_googlemapsstatic');

            if ($model->dlh_googlemap_url) {
                $arrMap['staticMap'] =
                    '<a href="' . $model->dlh_googlemap_url . '"' . ($model->rel ? ($objPage->outputFormat === 'html5' ? ' data-lightbox="' : ' rel="') . $model->rel . '"' : '')
                    . ' title="' . addslashes($model->linkTitle) . '"' . ($model->target ? ' onclick="window.open(this.href); return false;"' : '') . '>' . $arrMap['staticMap']
                    . '</a>';
            }
        }
        // dynamic map
        else {
            if ($model->dlh_googlemap_template && $model->dlh_googlemap_template !== 'ce_dlh_googlemaps_default') {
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
