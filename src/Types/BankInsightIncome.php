<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;

class BankInsightIncome extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var string $total Money in from payers labelled as income or paying in 3 of the last 6 months, in the period.
     */
    #[JsonProperty('total')]
    public string $total;

    /**
     * @var string $averageMonthly Income divided by the months of the period.
     */
    #[JsonProperty('average_monthly')]
    public string $averageMonthly;

    /**
     * @var ?string $shareOfMoneyIn Income as a percentage of money in; null with no money in.
     */
    #[JsonProperty('share_of_money_in')]
    public ?string $shareOfMoneyIn;

    /**
     * @var ?bool $lowCoverage True when income is below 50% of money in.
     */
    #[JsonProperty('low_coverage')]
    public ?bool $lowCoverage;

    /**
     * @var array<BankInsightIncomeSource> $sources Payers of income in 3 of the last 6 months, largest first.
     */
    #[JsonProperty('sources'), ArrayType([BankInsightIncomeSource::class])]
    public array $sources;

    /**
     * @param array{
     *   figure: string,
     *   total: string,
     *   averageMonthly: string,
     *   sources: array<BankInsightIncomeSource>,
     *   shareOfMoneyIn?: ?string,
     *   lowCoverage?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->total = $values['total'];
        $this->averageMonthly = $values['averageMonthly'];
        $this->shareOfMoneyIn = $values['shareOfMoneyIn'] ?? null;
        $this->lowCoverage = $values['lowCoverage'] ?? null;
        $this->sources = $values['sources'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
