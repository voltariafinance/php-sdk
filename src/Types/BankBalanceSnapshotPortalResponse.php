<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

/**
 * A daily balance reading as partners see it.
 */
class BankBalanceSnapshotPortalResponse extends JsonSerializableType
{
    /**
     * @var string $id Snapshot id.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $accountId Account the balance belongs to.
     */
    #[JsonProperty('account_id')]
    public string $accountId;

    /**
     * @var ?string $currentBalance Posted balance as last reported by the bank; pending transactions are not included.
     */
    #[JsonProperty('current_balance')]
    public ?string $currentBalance;

    /**
     * @var ?string $availableBalance Amount available to spend.
     */
    #[JsonProperty('available_balance')]
    public ?string $availableBalance;

    /**
     * @var ?string $currency ISO currency code.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var DateTime $checkedAt When the balance was read at the bank.
     */
    #[JsonProperty('checked_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $checkedAt;

    /**
     * @param array{
     *   id: string,
     *   accountId: string,
     *   checkedAt: DateTime,
     *   currentBalance?: ?string,
     *   availableBalance?: ?string,
     *   currency?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->accountId = $values['accountId'];
        $this->currentBalance = $values['currentBalance'] ?? null;
        $this->availableBalance = $values['availableBalance'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->checkedAt = $values['checkedAt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
