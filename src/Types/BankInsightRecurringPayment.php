<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

class BankInsightRecurringPayment extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var string $name Payer or payee, as the bank names it.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<BankInsightFrequencyEnum> $frequency How often it comes.
     */
    #[JsonProperty('frequency')]
    public string $frequency;

    /**
     * @var string $typicalAmount Median amount, positive.
     */
    #[JsonProperty('typical_amount')]
    public string $typicalAmount;

    /**
     * @var DateTime $lastDate Date of the latest one.
     */
    #[JsonProperty('last_date'), Date(Date::TYPE_DATE)]
    public DateTime $lastDate;

    /**
     * @param array{
     *   figure: string,
     *   name: string,
     *   frequency: value-of<BankInsightFrequencyEnum>,
     *   typicalAmount: string,
     *   lastDate: DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->name = $values['name'];
        $this->frequency = $values['frequency'];
        $this->typicalAmount = $values['typicalAmount'];
        $this->lastDate = $values['lastDate'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
