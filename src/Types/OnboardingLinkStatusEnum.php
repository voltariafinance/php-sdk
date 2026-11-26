<?php

namespace Voltaria\Types;

enum OnboardingLinkStatusEnum: string
{
    case Sent = "sent";
    case InProgress = "in_progress";
    case Completed = "completed";
    case Cancelled = "cancelled";
    case Expired = "expired";
}
