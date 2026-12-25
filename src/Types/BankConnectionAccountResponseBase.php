<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

class BankConnectionAccountResponseBase extends JsonSerializableType
{
    /**
     * @var string $id Account id.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var ?string $name Account name as the bank shows it.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $officialName The bank's formal name for the account.
     */
    #[JsonProperty('official_name')]
    public ?string $officialName;

    /**
     * @var ?string $mask Last characters of the account number; not always the last four digits.
     */
    #[JsonProperty('mask')]
    public ?string $mask;

    /**
     * @var ?string $type Account type, such as depository or credit.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $subtype Account subtype, such as checking or savings.
     */
    #[JsonProperty('subtype')]
    public ?string $subtype;

    /**
     * @var ?string $currency ISO currency code.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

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
     * @var ?DateTime $balanceUpdatedAt When the balance was last read at the bank.
     */
    #[JsonProperty('balance_updated_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $balanceUpdatedAt;

    /**
     * @var ?string $sortCode Sort code as 6 digits; null when the bank did not give it or the connection does not share account details.
     */
    #[JsonProperty('sort_code')]
    public ?string $sortCode;

    /**
     * @var ?string $accountNumber Full account number; null when the bank did not give it or the connection does not share account details.
     */
    #[JsonProperty('account_number')]
    public ?string $accountNumber;

    /**
     * @var ?bool $isPayoutAccount True when the sort code and account number match the client's active GBP payout account; false for an account without them.
     */
    #[JsonProperty('is_payout_account')]
    public ?bool $isPayoutAccount;

    /**
     * @param array{
     *   id: string,
     *   name?: ?string,
     *   officialName?: ?string,
     *   mask?: ?string,
     *   type?: ?string,
     *   subtype?: ?string,
     *   currency?: ?string,
     *   currentBalance?: ?string,
     *   availableBalance?: ?string,
     *   balanceUpdatedAt?: ?DateTime,
     *   sortCode?: ?string,
     *   accountNumber?: ?string,
     *   isPayoutAccount?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'] ?? null;
        $this->officialName = $values['officialName'] ?? null;
        $this->mask = $values['mask'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->subtype = $values['subtype'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->currentBalance = $values['currentBalance'] ?? null;
        $this->availableBalance = $values['availableBalance'] ?? null;
        $this->balanceUpdatedAt = $values['balanceUpdatedAt'] ?? null;
        $this->sortCode = $values['sortCode'] ?? null;
        $this->accountNumber = $values['accountNumber'] ?? null;
        $this->isPayoutAccount = $values['isPayoutAccount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
