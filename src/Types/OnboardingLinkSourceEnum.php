<?php

namespace Voltaria\Types;

enum OnboardingLinkSourceEnum: string
{
    case Console = "console";
    case PartnerPortal = "partner_portal";
    case PartnerApi = "partner_api";
}
