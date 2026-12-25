<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;
use DateTime;
use Voltaria\Core\Types\Date;

/**
 * A connection as partners and clients see it.
 */
class BankConnectionPortalResponse extends JsonSerializableType
{
    /**
     * @var string $id Connection id.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $clientId Client who connected the bank.
     */
    #[JsonProperty('client_id')]
    public string $clientId;

    /**
     * @var ?string $institutionId The bank's id at the provider.
     */
    #[JsonProperty('institution_id')]
    public ?string $institutionId;

    /**
     * @var ?string $institutionName Bank name.
     */
    #[JsonProperty('institution_name')]
    public ?string $institutionName;

    /**
     * @var value-of<BankConnectionStatusEnum> $status Connection state. One of the following: active, login_required, pending_expiration, revoked, removed, unsupported
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var ?value-of<BankConnectionStatusReasonEnum> $statusReason Why the connection is not active. One of the following: reauth_required, bank_action_required, no_accounts, consent_expiring, revoked_by_user, gone_at_provider, institution_unsupported, no_longer_needed, not_fixed_in_time
     */
    #[JsonProperty('status_reason')]
    public ?string $statusReason;

    /**
     * @var array<value-of<BankConnectionFeatureEnum>> $features Data the client agreed to share on this connection.
     */
    #[JsonProperty('features'), ArrayType(['string'])]
    public array $features;

    /**
     * @var ?DateTime $consentExpiresAt When the client's consent runs out unless they renew it.
     */
    #[JsonProperty('consent_expires_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $consentExpiresAt;

    /**
     * @var ?DateTime $lastSyncedAt When the transactions last finished syncing in full; null while the first sync is still getting the history, and always on a connection that does not share transactions.
     */
    #[JsonProperty('last_synced_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastSyncedAt;

    /**
     * @var ?DateTime $removalRequestedAt When removal at the provider was requested; the connection shares no more data from then on.
     */
    #[JsonProperty('removal_requested_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $removalRequestedAt;

    /**
     * @var ?DateTime $removedAt When the connection was removed at the provider.
     */
    #[JsonProperty('removed_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $removedAt;

    /**
     * @var DateTime $createdAt When the client connected the bank.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @var ?array<BankConnectionAccountResponseBase> $accounts Accounts shared on this connection, with their latest balances.
     */
    #[JsonProperty('accounts'), ArrayType([BankConnectionAccountResponseBase::class])]
    public ?array $accounts;

    /**
     * @var ?bool $canRefresh True when a refresh link can be created for this connection: its status is login_required, pending_expiration or revoked, or it does not share data the partner now collects (missing_features). Never while bank connections are turned off for the partner, nor for a removed or unsupported connection, or one whose removal was asked for.
     */
    #[JsonProperty('can_refresh')]
    public ?bool $canRefresh;

    /**
     * @var ?array<value-of<BankConnectionFeatureEnum>> $missingFeatures Data the partner collects that this connection does not share yet; a refresh asks the client for it.
     */
    #[JsonProperty('missing_features'), ArrayType(['string'])]
    public ?array $missingFeatures;

    /**
     * @param array{
     *   id: string,
     *   clientId: string,
     *   status: value-of<BankConnectionStatusEnum>,
     *   features: array<value-of<BankConnectionFeatureEnum>>,
     *   createdAt: DateTime,
     *   institutionId?: ?string,
     *   institutionName?: ?string,
     *   statusReason?: ?value-of<BankConnectionStatusReasonEnum>,
     *   consentExpiresAt?: ?DateTime,
     *   lastSyncedAt?: ?DateTime,
     *   removalRequestedAt?: ?DateTime,
     *   removedAt?: ?DateTime,
     *   accounts?: ?array<BankConnectionAccountResponseBase>,
     *   canRefresh?: ?bool,
     *   missingFeatures?: ?array<value-of<BankConnectionFeatureEnum>>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->clientId = $values['clientId'];
        $this->institutionId = $values['institutionId'] ?? null;
        $this->institutionName = $values['institutionName'] ?? null;
        $this->status = $values['status'];
        $this->statusReason = $values['statusReason'] ?? null;
        $this->features = $values['features'];
        $this->consentExpiresAt = $values['consentExpiresAt'] ?? null;
        $this->lastSyncedAt = $values['lastSyncedAt'] ?? null;
        $this->removalRequestedAt = $values['removalRequestedAt'] ?? null;
        $this->removedAt = $values['removedAt'] ?? null;
        $this->createdAt = $values['createdAt'];
        $this->accounts = $values['accounts'] ?? null;
        $this->canRefresh = $values['canRefresh'] ?? null;
        $this->missingFeatures = $values['missingFeatures'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
