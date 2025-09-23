<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\Security\Voter;

use Contao\CoreBundle\Security\DataContainer\CreateAction;
use Contao\CoreBundle\Security\DataContainer\DeleteAction;
use Contao\CoreBundle\Security\DataContainer\ReadAction;
use Contao\CoreBundle\Security\DataContainer\UpdateAction;
use Contao\CoreBundle\Security\Voter\DataContainer\AbstractDataContainerVoter;
use Contao\CoreBundle\Security\Voter\DataContainer\ParentAccessTrait;
use ContaoGraveyard\GoogleMapsBundle\Security\ContaoGraveyardGoogleMapsPermissions;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class GoogleMapsElementsAccessVoter extends AbstractDataContainerVoter
{
    use ParentAccessTrait;

    protected function getTable(): string
    {
        return 'tl_dlh_googlemaps_elements';
    }

    protected function hasAccess(TokenInterface $token, CreateAction|DeleteAction|ReadAction|UpdateAction $action): bool
    {
        return $this->accessDecisionManager->decide($token, [ContaoGraveyardGoogleMapsPermissions::USER_CAN_ACCESS_MODULE])
            && $this->hasAccessToParent($token, ContaoGraveyardGoogleMapsPermissions::USER_CAN_EDIT_ELEMENT, $action);
    }
}
