<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\Security\Voter;

use Contao\CoreBundle\Security\DataContainer\CreateAction;
use Contao\CoreBundle\Security\DataContainer\DeleteAction;
use Contao\CoreBundle\Security\DataContainer\ReadAction;
use Contao\CoreBundle\Security\DataContainer\UpdateAction;
use Contao\CoreBundle\Security\Voter\DataContainer\AbstractDataContainerVoter;
use ContaoGraveyard\GoogleMapsBundle\Security\ContaoGraveyardGoogleMapsPermissions;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;

class GoogleMapsAccessVoter extends AbstractDataContainerVoter
{
    public function __construct(
        private readonly AccessDecisionManagerInterface $accessDecisionManager,
    ) {
    }

    protected function getTable(): string
    {
        return 'tl_dlh_googlemaps';
    }

    protected function hasAccess(TokenInterface $token, CreateAction|DeleteAction|ReadAction|UpdateAction $action): bool
    {
        if (!$this->accessDecisionManager->decide($token, [ContaoGraveyardGoogleMapsPermissions::USER_CAN_ACCESS_MODULE])) {
            return false;
        }

        return match (true) {
            $action instanceof CreateAction => $this->accessDecisionManager->decide($token, [ContaoGraveyardGoogleMapsPermissions::USER_CAN_CREATE_ELEMENTS]),
            $action instanceof ReadAction,
            $action instanceof UpdateAction => $this->accessDecisionManager->decide($token, [ContaoGraveyardGoogleMapsPermissions::USER_CAN_EDIT_ELEMENT], (int) $action->getCurrentId()),
            $action instanceof DeleteAction => $this->accessDecisionManager->decide($token, [ContaoGraveyardGoogleMapsPermissions::USER_CAN_EDIT_ELEMENT], (int) $action->getCurrentId())
                && $this->accessDecisionManager->decide($token, [ContaoGraveyardGoogleMapsPermissions::USER_CAN_DELETE_ELEMENTS]),
        };
    }
}
