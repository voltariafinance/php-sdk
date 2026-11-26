<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;

class BankInsightCosts extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var string $averageMonthly Total divided by the months of the period.
     */
    #[JsonProperty('average_monthly')]
    public string $averageMonthly;

    /**
     * @var array<BankInsightCostCategory> $categories Per category, largest first.
     */
    #[JsonProperty('categories'), ArrayType([BankInsightCostCategory::class])]
    public array $categories;

    /**
     * @param array{
     *   figure: string,
     *   averageMonthly: string,
     *   categories: array<BankInsightCostCategory>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->averageMonthly = $values['averageMonthly'];
        $this->categories = $values['categories'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
