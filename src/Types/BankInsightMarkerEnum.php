<?php

namespace Voltaria\Types;

enum BankInsightMarkerEnum: string
{
    case Gambling = "gambling";
    case PaydayLoans = "payday_loans";
    case ReturnedDirectDebits = "returned_direct_debits";
    case BankCharges = "bank_charges";
    case CashWithdrawals = "cash_withdrawals";
    case DebtCollection = "debt_collection";
}
