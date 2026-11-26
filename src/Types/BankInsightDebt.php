<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;

class BankInsightDebt extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var string $totalMonthly Sum of the lenders' monthly payments.
     */
    #[JsonProperty('total_monthly')]
    public string $totalMonthly;

    /**
     * @var int $lenderCount Lenders paid.
     */
    #[JsonProperty('lender_count')]
    public int $lenderCount;

    /**
     * @var array<BankInsightLender> $lenders Largest first.
     */
    #[JsonProperty('lenders'), ArrayType([BankInsightLender::class])]
    public array $lenders;

    /**
     * @param array{
     *   figure: string,
     *   totalMonthly: string,
     *   lenderCount: int,
     *   lenders: array<BankInsightLender>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->totalMonthly = $values['totalMonthly'];
        $this->lenderCount = $values['lenderCount'];
        $this->lenders = $values['lenders'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
