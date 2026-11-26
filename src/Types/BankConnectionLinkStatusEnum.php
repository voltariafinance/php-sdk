<?php

namespace Voltaria\Types;

enum BankConnectionLinkStatusEnum: string
{
    case Pending = "pending";
    case Completed = "completed";
    case Exited = "exited";
    case Expired = "expired";
}
