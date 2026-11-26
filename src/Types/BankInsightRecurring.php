<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;

class BankInsightRecurring extends JsonSerializableType
{
    /**
     * @var array<BankInsightRecurringPayment> $incoming Up to 5 income sources, largest typical amount first.
     */
    #[JsonProperty('incoming'), ArrayType([BankInsightRecurringPayment::class])]
    public array $incoming;

    /**
     * @var array<BankInsightRecurringPayment> $outgoing Up to 5 recurring payments out, largest typical amount first.
     */
    #[JsonProperty('outgoing'), ArrayType([BankInsightRecurringPayment::class])]
    public array $outgoing;

    /**
     * @param array{
     *   incoming: array<BankInsightRecurringPayment>,
     *   outgoing: array<BankInsightRecurringPayment>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->incoming = $values['incoming'];
        $this->outgoing = $values['outgoing'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
