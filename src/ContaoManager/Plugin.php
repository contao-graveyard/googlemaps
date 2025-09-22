<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use ContaoGraveyard\GoogleMapsBundle\ContaoGraveyardGoogleMapsBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            (new BundleConfig(ContaoGraveyardGoogleMapsBundle::class))
                ->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}
