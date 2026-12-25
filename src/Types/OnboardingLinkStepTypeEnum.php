<?php

namespace Voltaria\Types;

enum OnboardingLinkStepTypeEnum: string
{
    case IdVerification = "id_verification";
    case OpenBanking = "open_banking";
    case Repayments = "repayments";
}
