<?php

namespace Voltaria\Types;

enum OnboardingLinkCancelReasonEnum: string
{
    case Manual = "manual";
    case Replaced = "replaced";
}
