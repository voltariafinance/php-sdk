<?php

namespace Voltaria\Types;

enum OnboardingLinkActorTypeEnum: string
{
    case Ops = "ops";
    case PartnerUser = "partner_user";
    case PartnerApi = "partner_api";
    case Recipient = "recipient";
    case System = "system";
}
