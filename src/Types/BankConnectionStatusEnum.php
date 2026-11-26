<?php

namespace Voltaria\Types;

enum BankConnectionStatusEnum: string
{
    case Active = "active";
    case LoginRequired = "login_required";
    case PendingExpiration = "pending_expiration";
    case Revoked = "revoked";
    case Removed = "removed";
    case Unsupported = "unsupported";
}
