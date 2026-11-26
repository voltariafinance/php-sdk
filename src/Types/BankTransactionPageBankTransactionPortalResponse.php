<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;

class BankTransactionPageBankTransactionPortalResponse extends JsonSerializableType
{
    /**
     * @var array<BankTransactionPortalResponse> $items
     */
    #[JsonProperty('items'), ArrayType([BankTransactionPortalResponse::class])]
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
     * @var ?array<BankTransactionTotal> $totals One total per currency over every transaction the filters match, not only this page; amounts are never converted.
     */
    #[JsonProperty('totals'), ArrayType([BankTransactionTotal::class])]
    public ?array $totals;

    /**
     * @param array{
     *   items: array<BankTransactionPortalResponse>,
     *   page?: ?int,
     *   pageSize?: ?int,
     *   itemsInPage?: ?int,
     *   totalItems?: ?int,
     *   totalPages?: ?int,
     *   hasNext?: ?bool,
     *   hasPrevious?: ?bool,
     *   totals?: ?array<BankTransactionTotal>,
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
        $this->totals = $values['totals'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
