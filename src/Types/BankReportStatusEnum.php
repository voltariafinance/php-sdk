<?php

namespace Voltaria\Types;

enum BankReportStatusEnum: string
{
    case Pending = "pending";
    case Ready = "ready";
    case Failed = "failed";
}
