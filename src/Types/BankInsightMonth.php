<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

class BankInsightMonth extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var string $month Calendar month.
     */
    #[JsonProperty('month')]
    public string $month;

    /**
     * @var DateTime $start First day counted.
     */
    #[JsonProperty('start'), Date(Date::TYPE_DATE)]
    public DateTime $start;

    /**
     * @var DateTime $end Last day counted.
     */
    #[JsonProperty('end'), Date(Date::TYPE_DATE)]
    public DateTime $end;

    /**
     * @var bool $partial True when the period covers only part of the month.
     */
    #[JsonProperty('partial')]
    public bool $partial;

    /**
     * @var string $income Income.
     */
    #[JsonProperty('income')]
    public string $income;

    /**
     * @var string $fixed Fixed costs.
     */
    #[JsonProperty('fixed')]
    public string $fixed;

    /**
     * @var string $flexible Flexible costs.
     */
    #[JsonProperty('flexible')]
    public string $flexible;

    /**
     * @var string $affordability Income minus fixed and flexible costs.
     */
    #[JsonProperty('affordability')]
    public string $affordability;

    /**
     * @var ?BankInsightLowestBalance $lowestBalance Lowest total balance; null outside the balance window.
     */
    #[JsonProperty('lowest_balance')]
    public ?BankInsightLowestBalance $lowestBalance;

    /**
     * @param array{
     *   figure: string,
     *   month: string,
     *   start: DateTime,
     *   end: DateTime,
     *   partial: bool,
     *   income: string,
     *   fixed: string,
     *   flexible: string,
     *   affordability: string,
     *   lowestBalance?: ?BankInsightLowestBalance,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->month = $values['month'];
        $this->start = $values['start'];
        $this->end = $values['end'];
        $this->partial = $values['partial'];
        $this->income = $values['income'];
        $this->fixed = $values['fixed'];
        $this->flexible = $values['flexible'];
        $this->affordability = $values['affordability'];
        $this->lowestBalance = $values['lowestBalance'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
