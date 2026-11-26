<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;

class BankInsightRiskMarker extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var value-of<BankInsightMarkerEnum> $marker Risk marker.
     */
    #[JsonProperty('marker')]
    public string $marker;

    /**
     * @var int $count Transactions.
     */
    #[JsonProperty('count')]
    public int $count;

    /**
     * @var string $amount Their total, as a positive amount.
     */
    #[JsonProperty('amount')]
    public string $amount;

    /**
     * @var ?string $incomeShare Amount as a percentage of income; null with no income.
     */
    #[JsonProperty('income_share')]
    public ?string $incomeShare;

    /**
     * @param array{
     *   figure: string,
     *   marker: value-of<BankInsightMarkerEnum>,
     *   count: int,
     *   amount: string,
     *   incomeShare?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->marker = $values['marker'];
        $this->count = $values['count'];
        $this->amount = $values['amount'];
        $this->incomeShare = $values['incomeShare'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
