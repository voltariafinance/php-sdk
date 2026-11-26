<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;

class BankTransactionTotal extends JsonSerializableType
{
    /**
     * @var ?string $currency ISO currency code; null when neither the transaction nor its account has one.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var string $amount Sum of the listed transactions in this currency: positive is money in, negative is money out.
     */
    #[JsonProperty('amount')]
    public string $amount;

    /**
     * @var int $count Listed transactions in this currency.
     */
    #[JsonProperty('count')]
    public int $count;

    /**
     * @param array{
     *   amount: string,
     *   count: int,
     *   currency?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->currency = $values['currency'] ?? null;
        $this->amount = $values['amount'];
        $this->count = $values['count'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
