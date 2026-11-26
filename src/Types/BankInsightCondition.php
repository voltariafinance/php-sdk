<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;

class BankInsightCondition extends JsonSerializableType
{
    /**
     * @var string $figure Key of this figure; its transactions are listed under this key.
     */
    #[JsonProperty('figure')]
    public string $figure;

    /**
     * @var value-of<BankInsightConditionEnum> $condition Condition checked.
     */
    #[JsonProperty('condition')]
    public string $condition;

    /**
     * @var bool $met Whether it holds.
     */
    #[JsonProperty('met')]
    public bool $met;

    /**
     * @param array{
     *   figure: string,
     *   condition: value-of<BankInsightConditionEnum>,
     *   met: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->figure = $values['figure'];
        $this->condition = $values['condition'];
        $this->met = $values['met'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
