<?php

namespace Voltaria\Types;

enum BankInsightConditionEnum: string
{
    case ReturnedDirectDebit = "returned_direct_debit";
    case DebtCollection = "debt_collection";
    case NegativeBalance = "negative_balance";
}
