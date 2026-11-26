<?php

namespace Voltaria\Types;

enum OnboardingLinkStateFilterEnum: string
{
    case Open = "open";
    case Completed = "completed";
    case Expired = "expired";
    case Cancelled = "cancelled";
}
