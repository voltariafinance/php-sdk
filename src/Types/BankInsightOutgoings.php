<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;

class BankInsightOutgoings extends JsonSerializableType
{
    /**
     * @var string $averageMonthly Fixed plus flexible costs per month.
     */
    #[JsonProperty('average_monthly')]
    public string $averageMonthly;

    /**
     * @var BankInsightCosts $fixed Rent or mortgage, utilities, tax, insurance, loan and card payments.
     */
    #[JsonProperty('fixed')]
    public BankInsightCosts $fixed;

    /**
     * @var BankInsightCosts $flexible All other money out.
     */
    #[JsonProperty('flexible')]
    public BankInsightCosts $flexible;

    /**
     * @param array{
     *   averageMonthly: string,
     *   fixed: BankInsightCosts,
     *   flexible: BankInsightCosts,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->averageMonthly = $values['averageMonthly'];
        $this->fixed = $values['fixed'];
        $this->flexible = $values['flexible'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
