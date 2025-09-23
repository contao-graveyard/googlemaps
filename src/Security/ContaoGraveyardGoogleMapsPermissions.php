<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\Security;

final class ContaoGraveyardGoogleMapsPermissions
{
    public const string USER_CAN_ACCESS_MODULE = 'contao_user.modules.dlh_googlemaps';

    public const string USER_CAN_EDIT_ELEMENT = 'contao_user.dlh_googlemapss';

    public const string USER_CAN_CREATE_ELEMENTS = 'contao_user.dlh_googlemapsp.create';

    public const string USER_CAN_DELETE_ELEMENTS = 'contao_user.dlh_googlemapsp.delete';
}
