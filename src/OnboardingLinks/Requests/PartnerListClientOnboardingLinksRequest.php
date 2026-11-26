<?php

namespace Voltaria\OnboardingLinks\Requests;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Types\OnboardingLinkStateFilterEnum;

class PartnerListClientOnboardingLinksRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<OnboardingLinkStateFilterEnum> $state
     */
    public ?string $state;

    /**
     * @var ?int $page
     */
    public ?int $page;

    /**
     * @var ?int $pageSize
     */
    public ?int $pageSize;

    /**
     * @param array{
     *   state?: ?value-of<OnboardingLinkStateFilterEnum>,
     *   page?: ?int,
     *   pageSize?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->state = $values['state'] ?? null;
        $this->page = $values['page'] ?? null;
        $this->pageSize = $values['pageSize'] ?? null;
    }
}
