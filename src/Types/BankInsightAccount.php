<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

class BankInsightAccount extends JsonSerializableType
{
    /**
     * @var string $accountId Account id.
     */
    #[JsonProperty('account_id')]
    public string $accountId;

    /**
     * @var ?string $institutionName Bank name.
     */
    #[JsonProperty('institution_name')]
    public ?string $institutionName;

    /**
     * @var ?string $name Account name as the bank shows it.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $mask Last characters of the account number.
     */
    #[JsonProperty('mask')]
    public ?string $mask;

    /**
     * @var ?string $currency ISO currency code.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?DateTime $historyStart Date of its earliest transaction; null with none.
     */
    #[JsonProperty('history_start'), Date(Date::TYPE_DATE)]
    public ?DateTime $historyStart;

    /**
     * @var ?DateTime $lastSynced Last day its transactions were synced.
     */
    #[JsonProperty('last_synced'), Date(Date::TYPE_DATE)]
    public ?DateTime $lastSynced;

    /**
     * @var bool $inBalance Counted in the balance figures.
     */
    #[JsonProperty('in_balance')]
    public bool $inBalance;

    /**
     * @param array{
     *   accountId: string,
     *   inBalance: bool,
     *   institutionName?: ?string,
     *   name?: ?string,
     *   mask?: ?string,
     *   currency?: ?string,
     *   historyStart?: ?DateTime,
     *   lastSynced?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->accountId = $values['accountId'];
        $this->institutionName = $values['institutionName'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->mask = $values['mask'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->historyStart = $values['historyStart'] ?? null;
        $this->lastSynced = $values['lastSynced'] ?? null;
        $this->inBalance = $values['inBalance'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
