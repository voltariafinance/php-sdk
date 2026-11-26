<?php

namespace Voltaria\Types;

enum OnboardingLinkStepStatusEnum: string
{
    case Pending = "pending";
    case InProgress = "in_progress";
    case Completed = "completed";
    case Declined = "declined";
}
