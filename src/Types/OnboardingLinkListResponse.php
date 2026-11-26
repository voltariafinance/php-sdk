<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;

class OnboardingLinkListResponse extends JsonSerializableType
{
    /**
     * @var array<OnboardingLinkSummaryResponse> $items
     */
    #[JsonProperty('items'), ArrayType([OnboardingLinkSummaryResponse::class])]
    public array $items;

    /**
     * @var ?int $page Current page number
     */
    #[JsonProperty('page')]
    public ?int $page;

    /**
     * @var ?int $pageSize Number of items per page
     */
    #[JsonProperty('page_size')]
    public ?int $pageSize;

    /**
     * @var ?int $itemsInPage Number of items in the current page
     */
    #[JsonProperty('items_in_page')]
    public ?int $itemsInPage;

    /**
     * @var ?int $totalItems Total number of items across all pages
     */
    #[JsonProperty('total_items')]
    public ?int $totalItems;

    /**
     * @var ?int $totalPages Total number of pages available
     */
    #[JsonProperty('total_pages')]
    public ?int $totalPages;

    /**
     * @var ?bool $hasNext Indicates if there is a next page
     */
    #[JsonProperty('has_next')]
    public ?bool $hasNext;

    /**
     * @var ?bool $hasPrevious Indicates if there is a previous page
     */
    #[JsonProperty('has_previous')]
    public ?bool $hasPrevious;

    /**
     * @var ?array<string, int> $counts Link counts per filter pill (`open`, `completed`, `expired`, `cancelled`).
     */
    #[JsonProperty('counts'), ArrayType(['string' => 'integer'])]
    public ?array $counts;

    /**
     * @param array{
     *   items: array<OnboardingLinkSummaryResponse>,
     *   page?: ?int,
     *   pageSize?: ?int,
     *   itemsInPage?: ?int,
     *   totalItems?: ?int,
     *   totalPages?: ?int,
     *   hasNext?: ?bool,
     *   hasPrevious?: ?bool,
     *   counts?: ?array<string, int>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->items = $values['items'];
        $this->page = $values['page'] ?? null;
        $this->pageSize = $values['pageSize'] ?? null;
        $this->itemsInPage = $values['itemsInPage'] ?? null;
        $this->totalItems = $values['totalItems'] ?? null;
        $this->totalPages = $values['totalPages'] ?? null;
        $this->hasNext = $values['hasNext'] ?? null;
        $this->hasPrevious = $values['hasPrevious'] ?? null;
        $this->counts = $values['counts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
