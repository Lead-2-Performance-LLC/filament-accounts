<?php

namespace TomatoPHP\FilamentAccounts\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string loadAccountModelClass()
 * @method static string loadTeamModelClass()
 * @method static string loadTeamInvitationModelClass()
 * @method static string loadTeamMembershipModelClass()
 * @method static string loadAccountResourceClass()
 * @method static string loadTeamResourceClass()
 * @method static string loadAccountRelationsResourceClass()
 * @method static string loadAccountFormResourceClass()
 * @method static string loadAccountTableResourceClass()
 * @method static string loadAccountTableActionsResourceClass()
 * @method static string loadAccountFiltersResourceClass()
 * @method static string loadAccountPagesResourceClass()
 * @method static string loadAccountRequestResourceClass()
 * @method static string loadAccountRequestModelClass()
 * @method static string loadContactResourceClass()
 * @method static string loadAccountTypePageClass()
 * @method static string loadAccountRequestTypePageClass()
 * @method static string loadAccountRequestStatusPageClass()
 * @method static string loadContactStatusPageClass()
 * @method static string loadAccountMetaModelClass()
 * @method static string loadContactMetaModelClass()
 * @method static string loadAccountRequestMetaModelClass()
 */

class FilamentAccountsHelpers extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return 'filament-accounts-helpers';
    }
}
