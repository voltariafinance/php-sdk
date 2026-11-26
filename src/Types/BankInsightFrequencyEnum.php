<?php

namespace Voltaria\Types;

enum BankInsightFrequencyEnum: string
{
    case Weekly = "weekly";
    case FourWeekly = "four_weekly";
    case Monthly = "monthly";
    case Irregular = "irregular";
}
