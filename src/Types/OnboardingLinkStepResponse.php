<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

class OnboardingLinkStepResponse extends JsonSerializableType
{
    /**
     * @var string $id Step ID.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var value-of<OnboardingLinkStepTypeEnum> $stepType Kind of step: `id_verification`, `open_banking` or `repayments`.
     */
    #[JsonProperty('step_type')]
    public string $stepType;

    /**
     * @var value-of<OnboardingLinkStepActionEnum> $action Specific action for the step: `verify_id`, `connect_bank`, `reconnect_bank`, `set_up_vrp` or `set_up_direct_debit`.
     */
    #[JsonProperty('action')]
    public string $action;

    /**
     * @var value-of<OnboardingLinkStepStatusEnum> $status Current step state: `pending`, `in_progress`, `completed`, or `declined`.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var ?bool $isReconnect True when an open_banking step reconnects an existing bank.
     */
    #[JsonProperty('is_reconnect')]
    public ?bool $isReconnect;

    /**
     * @var ?DateTime $startedAt When the person first started this step.
     */
    #[JsonProperty('started_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $startedAt;

    /**
     * @var ?DateTime $completedAt When this step finished.
     */
    #[JsonProperty('completed_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $completedAt;

    /**
     * @var ?DateTime $declinedAt When an ID verification step was declined.
     */
    #[JsonProperty('declined_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $declinedAt;

    /**
     * @param array{
     *   id: string,
     *   stepType: value-of<OnboardingLinkStepTypeEnum>,
     *   action: value-of<OnboardingLinkStepActionEnum>,
     *   status: value-of<OnboardingLinkStepStatusEnum>,
     *   isReconnect?: ?bool,
     *   startedAt?: ?DateTime,
     *   completedAt?: ?DateTime,
     *   declinedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->stepType = $values['stepType'];
        $this->action = $values['action'];
        $this->status = $values['status'];
        $this->isReconnect = $values['isReconnect'] ?? null;
        $this->startedAt = $values['startedAt'] ?? null;
        $this->completedAt = $values['completedAt'] ?? null;
        $this->declinedAt = $values['declinedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
