<?php

namespace Voltaria\Types;

enum BankConnectionFeatureEnum: string
{
    case Transactions = "transactions";
    case Balance = "balance";
    case Assets = "assets";
    case AccountDetails = "account_details";
}
