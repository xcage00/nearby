<?php

declare(strict_types=1);

namespace App\Enums;

enum RoleName: string
{
    case Customer = 'customer';
    case Driver = 'driver';
    case ProviderOwner = 'provider_owner';
    case FleetPartner = 'fleet_partner';

    case SuperAdmin = 'super_admin';
    case OpsAdmin = 'ops_admin';
    case VerificationOfficer = 'verification_officer';
    case FinanceAdmin = 'finance_admin';
    case SupportAgent = 'support_agent';
    case ContentModerator = 'content_moderator';

    public function isAdministrative(): bool
    {
        return match ($this) {
            self::SuperAdmin,
            self::OpsAdmin,
            self::VerificationOfficer,
            self::FinanceAdmin,
            self::SupportAgent,
            self::ContentModerator => true,
            default => false,
        };
    }
}