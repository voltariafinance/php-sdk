<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

class BankInsightIncomeSource extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var string $name Payer, as the bank names it.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $category Plaid's detailed category of the latest payment.
     */
    #[JsonProperty('category')]
    public ?string $category;

    /**
     * @var string $averageMonthly Total from this payer divided by the months of the period.
     */
    #[JsonProperty('average_monthly')]
    public string $averageMonthly;

    /**
     * @var DateTime $lastReceived Date of the latest payment.
     */
    #[JsonProperty('last_received'), Date(Date::TYPE_DATE)]
    public DateTime $lastReceived;

    /**
     * @var int $monthsReceived Months of the period with at least one payment.
     */
    #[JsonProperty('months_received')]
    public int $monthsReceived;

    /**
     * @var int $monthsTotal Months in the period.
     */
    #[JsonProperty('months_total')]
    public int $monthsTotal;

    /**
     * @var ?string $lowestAmount Smallest payment in the period.
     */
    #[JsonProperty('lowest_amount')]
    public ?string $lowestAmount;

    /**
     * @var ?string $highestAmount Largest payment in the period.
     */
    #[JsonProperty('highest_amount')]
    public ?string $highestAmount;

    /**
     * @param array{
     *   figure: string,
     *   name: string,
     *   averageMonthly: string,
     *   lastReceived: DateTime,
     *   monthsReceived: int,
     *   monthsTotal: int,
     *   category?: ?string,
     *   lowestAmount?: ?string,
     *   highestAmount?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->name = $values['name'];
        $this->category = $values['category'] ?? null;
        $this->averageMonthly = $values['averageMonthly'];
        $this->lastReceived = $values['lastReceived'];
        $this->monthsReceived = $values['monthsReceived'];
        $this->monthsTotal = $values['monthsTotal'];
        $this->lowestAmount = $values['lowestAmount'] ?? null;
        $this->highestAmount = $values['highestAmount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
