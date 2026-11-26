<?php

namespace Voltaria\Types;

enum OnboardingLinkEventTypeEnum: string
{
    case Created = "created";
    case EmailSent = "email_sent";
    case ReminderSent = "reminder_sent";
    case FirstOpened = "first_opened";
    case StepStarted = "step_started";
    case StepCompleted = "step_completed";
    case IdDeclined = "id_declined";
    case Completed = "completed";
    case Cancelled = "cancelled";
    case Expired = "expired";
}
