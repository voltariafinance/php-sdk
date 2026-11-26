<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;

class BankInsightFinancialDifficulty extends JsonSerializableType
{
    /**
     * @var bool $raised True when any condition is met.
     */
    #[JsonProperty('raised')]
    public bool $raised;

    /**
     * @var array<BankInsightCondition> $conditions All three conditions.
     */
    #[JsonProperty('conditions'), ArrayType([BankInsightCondition::class])]
    public array $conditions;

    /**
     * @param array{
     *   raised: bool,
     *   conditions: array<BankInsightCondition>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->raised = $values['raised'];
        $this->conditions = $values['conditions'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
