<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;

class BankInsightCostCategory extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var string $category Cost category; sensitive spending is under other.
     */
    #[JsonProperty('category')]
    public string $category;

    /**
     * @var string $averageMonthly Category total divided by the months of the period.
     */
    #[JsonProperty('average_monthly')]
    public string $averageMonthly;

    /**
     * @param array{
     *   figure: string,
     *   category: string,
     *   averageMonthly: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->category = $values['category'];
        $this->averageMonthly = $values['averageMonthly'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
