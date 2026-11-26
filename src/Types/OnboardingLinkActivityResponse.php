<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;
use DateTime;
use Voltaria\Core\Types\Date;

class OnboardingLinkActivityResponse extends JsonSerializableType
{
    /**
     * @var string $id Activity event ID.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var ?string $stepId Step ID when this event pertains to a specific step.
     */
    #[JsonProperty('step_id')]
    public ?string $stepId;

    /**
     * @var value-of<OnboardingLinkEventTypeEnum> $eventType Activity event type.
     */
    #[JsonProperty('event_type')]
    public string $eventType;

    /**
     * @var value-of<OnboardingLinkActorTypeEnum> $actorType Who triggered this event: `ops`, `partner_user`, `partner_api`, `recipient`, or `system`.
     */
    #[JsonProperty('actor_type')]
    public string $actorType;

    /**
     * @var ?string $actorName Display name of the person who performed the action, when applicable.
     */
    #[JsonProperty('actor_name')]
    public ?string $actorName;

    /**
     * @var ?array<string, mixed> $details Event-specific metadata such as device type or step type.
     */
    #[JsonProperty('details'), ArrayType(['string' => 'mixed'])]
    public ?array $details;

    /**
     * @var DateTime $createdAt When this activity occurred.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @param array{
     *   id: string,
     *   eventType: value-of<OnboardingLinkEventTypeEnum>,
     *   actorType: value-of<OnboardingLinkActorTypeEnum>,
     *   createdAt: DateTime,
     *   stepId?: ?string,
     *   actorName?: ?string,
     *   details?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->stepId = $values['stepId'] ?? null;
        $this->eventType = $values['eventType'];
        $this->actorType = $values['actorType'];
        $this->actorName = $values['actorName'] ?? null;
        $this->details = $values['details'] ?? null;
        $this->createdAt = $values['createdAt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
