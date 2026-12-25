<?php

namespace Voltaria\Types;

enum OnboardingLinkStepActionEnum: string
{
    case VerifyId = "verify_id";
    case ConnectBank = "connect_bank";
    case ReconnectBank = "reconnect_bank";
    case SetUpVrp = "set_up_vrp";
    case SetUpDirectDebit = "set_up_direct_debit";
}
