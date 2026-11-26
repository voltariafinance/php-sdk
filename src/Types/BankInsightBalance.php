<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use DateTime;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\Date;
use Voltaria\Core\Types\ArrayType;

class BankInsightBalance extends JsonSerializableType
{
    /**
     * @var ?DateTime $start First day every summed account covers; null when there is none.
     */
    #[JsonProperty('start'), Date(Date::TYPE_DATE)]
    public ?DateTime $start;

    /**
     * @var ?DateTime $end Last day; before the period end when a bank stopped sharing.
     */
    #[JsonProperty('end'), Date(Date::TYPE_DATE)]
    public ?DateTime $end;

    /**
     * @var ?string $average Average daily total balance of current and savings accounts.
     */
    #[JsonProperty('average')]
    public ?string $average;

    /**
     * @var ?BankInsightLowestBalance $lowest Lowest day.
     */
    #[JsonProperty('lowest')]
    public ?BankInsightLowestBalance $lowest;

    /**
     * @var BankInsightDayCount $negativeDays30 Negative days in the 30 days up to the end.
     */
    #[JsonProperty('negative_days_30')]
    public BankInsightDayCount $negativeDays30;

    /**
     * @var BankInsightDayCount $negativeDaysPeriod Negative days from start to end.
     */
    #[JsonProperty('negative_days_period')]
    public BankInsightDayCount $negativeDaysPeriod;

    /**
     * @var array<string> $accountsWithoutBalance Current or savings accounts left out: no dated balance read.
     */
    #[JsonProperty('accounts_without_balance'), ArrayType(['string'])]
    public array $accountsWithoutBalance;

    /**
     * @param array{
     *   negativeDays30: BankInsightDayCount,
     *   negativeDaysPeriod: BankInsightDayCount,
     *   accountsWithoutBalance: array<string>,
     *   start?: ?DateTime,
     *   end?: ?DateTime,
     *   average?: ?string,
     *   lowest?: ?BankInsightLowestBalance,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->start = $values['start'] ?? null;
        $this->end = $values['end'] ?? null;
        $this->average = $values['average'] ?? null;
        $this->lowest = $values['lowest'] ?? null;
        $this->negativeDays30 = $values['negativeDays30'];
        $this->negativeDaysPeriod = $values['negativeDaysPeriod'];
        $this->accountsWithoutBalance = $values['accountsWithoutBalance'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
