<?php

namespace Voltaria\Types;

enum BankConnectionStatusReasonEnum: string
{
    case ReauthRequired = "reauth_required";
    case BankActionRequired = "bank_action_required";
    case NoAccounts = "no_accounts";
    case ConsentExpiring = "consent_expiring";
    case RevokedByUser = "revoked_by_user";
    case GoneAtProvider = "gone_at_provider";
    case InstitutionUnsupported = "institution_unsupported";
    case NoLongerNeeded = "no_longer_needed";
    case NotFixedInTime = "not_fixed_in_time";
}
