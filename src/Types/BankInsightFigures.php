<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;

class BankInsightFigures extends JsonSerializableType
{
    /**
     * @var string $monthCount Months the period covers; the divisor for monthly averages.
     */
    #[JsonProperty('month_count')]
    public string $monthCount;

    /**
     * @var ?BankInsightMoneyIn $moneyIn Money in on current and savings accounts, without transfers between the client's accounts.
     */
    #[JsonProperty('money_in')]
    public ?BankInsightMoneyIn $moneyIn;

    /**
     * @var BankInsightIncome $income Income.
     */
    #[JsonProperty('income')]
    public BankInsightIncome $income;

    /**
     * @var ?BankInsightMoneyIn $otherMoneyIn Money in that is not income.
     */
    #[JsonProperty('other_money_in')]
    public ?BankInsightMoneyIn $otherMoneyIn;

    /**
     * @var BankInsightOutgoings $outgoings Fixed and flexible costs.
     */
    #[JsonProperty('outgoings')]
    public BankInsightOutgoings $outgoings;

    /**
     * @var string $affordability Average monthly income minus fixed and flexible costs.
     */
    #[JsonProperty('affordability')]
    public string $affordability;

    /**
     * @var ?string $moneyInMinusOut Average monthly money in minus money out.
     */
    #[JsonProperty('money_in_minus_out')]
    public ?string $moneyInMinusOut;

    /**
     * @var array<BankInsightMonth> $months Each month of the period.
     */
    #[JsonProperty('months'), ArrayType([BankInsightMonth::class])]
    public array $months;

    /**
     * @var BankInsightBalance $balance Total balance figures.
     */
    #[JsonProperty('balance')]
    public BankInsightBalance $balance;

    /**
     * @var BankInsightDebt $debt Existing debt.
     */
    #[JsonProperty('debt')]
    public BankInsightDebt $debt;

    /**
     * @var array<BankInsightRiskMarker> $riskMarkers All six markers.
     */
    #[JsonProperty('risk_markers'), ArrayType([BankInsightRiskMarker::class])]
    public array $riskMarkers;

    /**
     * @var BankInsightRecurring $recurring Top recurring payments.
     */
    #[JsonProperty('recurring')]
    public BankInsightRecurring $recurring;

    /**
     * @var ?BankInsightFinancialDifficulty $financialDifficulty Individual clients only; null for companies.
     */
    #[JsonProperty('financial_difficulty')]
    public ?BankInsightFinancialDifficulty $financialDifficulty;

    /**
     * @var array<BankInsightAccount> $accounts Accounts counted.
     */
    #[JsonProperty('accounts'), ArrayType([BankInsightAccount::class])]
    public array $accounts;

    /**
     * @param array{
     *   monthCount: string,
     *   income: BankInsightIncome,
     *   outgoings: BankInsightOutgoings,
     *   affordability: string,
     *   months: array<BankInsightMonth>,
     *   balance: BankInsightBalance,
     *   debt: BankInsightDebt,
     *   riskMarkers: array<BankInsightRiskMarker>,
     *   recurring: BankInsightRecurring,
     *   accounts: array<BankInsightAccount>,
     *   moneyIn?: ?BankInsightMoneyIn,
     *   otherMoneyIn?: ?BankInsightMoneyIn,
     *   moneyInMinusOut?: ?string,
     *   financialDifficulty?: ?BankInsightFinancialDifficulty,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->monthCount = $values['monthCount'];
        $this->moneyIn = $values['moneyIn'] ?? null;
        $this->income = $values['income'];
        $this->otherMoneyIn = $values['otherMoneyIn'] ?? null;
        $this->outgoings = $values['outgoings'];
        $this->affordability = $values['affordability'];
        $this->moneyInMinusOut = $values['moneyInMinusOut'] ?? null;
        $this->months = $values['months'];
        $this->balance = $values['balance'];
        $this->debt = $values['debt'];
        $this->riskMarkers = $values['riskMarkers'];
        $this->recurring = $values['recurring'];
        $this->financialDifficulty = $values['financialDifficulty'] ?? null;
        $this->accounts = $values['accounts'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
