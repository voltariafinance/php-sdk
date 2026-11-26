<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

class BankInsightLender extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var string $name Lender, as the bank names it.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $category Plaid's detailed category of the latest payment.
     */
    #[JsonProperty('category')]
    public ?string $category;

    /**
     * @var string $averageMonthly Payments divided by the months of the period.
     */
    #[JsonProperty('average_monthly')]
    public string $averageMonthly;

    /**
     * @var DateTime $lastPaid Date of the latest payment.
     */
    #[JsonProperty('last_paid'), Date(Date::TYPE_DATE)]
    public DateTime $lastPaid;

    /**
     * @param array{
     *   figure: string,
     *   name: string,
     *   averageMonthly: string,
     *   lastPaid: DateTime,
     *   category?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->name = $values['name'];
        $this->category = $values['category'] ?? null;
        $this->averageMonthly = $values['averageMonthly'];
        $this->lastPaid = $values['lastPaid'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
