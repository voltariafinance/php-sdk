<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

/**
 * A transaction as partners see it.
 */
class BankTransactionPortalResponse extends JsonSerializableType
{
    /**
     * @var string $id Transaction id.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $connectionId Connection the transaction came through.
     */
    #[JsonProperty('connection_id')]
    public string $connectionId;

    /**
     * @var string $accountId Account the transaction is on.
     */
    #[JsonProperty('account_id')]
    public string $accountId;

    /**
     * @var string $amount Signed amount: positive is money in, negative is money out.
     */
    #[JsonProperty('amount')]
    public string $amount;

    /**
     * @var ?string $currency ISO currency code.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var DateTime $date Date the transaction posted, or the pending date.
     */
    #[JsonProperty('date'), Date(Date::TYPE_DATE)]
    public DateTime $date;

    /**
     * @var ?DateTime $authorizedDate Date the transaction was authorised.
     */
    #[JsonProperty('authorized_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $authorizedDate;

    /**
     * @var ?string $description Description as the bank gives it.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $merchantName Merchant name.
     */
    #[JsonProperty('merchant_name')]
    public ?string $merchantName;

    /**
     * @var ?string $category Top-level category.
     */
    #[JsonProperty('category')]
    public ?string $category;

    /**
     * @var bool $pending True while the transaction has not posted.
     */
    #[JsonProperty('pending')]
    public bool $pending;

    /**
     * @param array{
     *   id: string,
     *   connectionId: string,
     *   accountId: string,
     *   amount: string,
     *   date: DateTime,
     *   pending: bool,
     *   currency?: ?string,
     *   authorizedDate?: ?DateTime,
     *   description?: ?string,
     *   merchantName?: ?string,
     *   category?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->connectionId = $values['connectionId'];
        $this->accountId = $values['accountId'];
        $this->amount = $values['amount'];
        $this->currency = $values['currency'] ?? null;
        $this->date = $values['date'];
        $this->authorizedDate = $values['authorizedDate'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->merchantName = $values['merchantName'] ?? null;
        $this->category = $values['category'] ?? null;
        $this->pending = $values['pending'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
