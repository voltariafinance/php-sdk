<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Core\Types\ArrayType;
use DateTime;
use Voltaria\Core\Types\Date;

/**
 * A link that starts a new bank connection or refreshes an existing one.
 */
class BankConnectionLinkResponse extends JsonSerializableType
{
    /**
     * @var string $id Link id.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $clientId Client the link is for.
     */
    #[JsonProperty('client_id')]
    public string $clientId;

    /**
     * @var value-of<BankConnectionLinkTypeEnum> $linkType new starts a new connection, update refreshes connection_id. One of the following: new, update
     */
    #[JsonProperty('link_type')]
    public string $linkType;

    /**
     * @var value-of<BankConnectionLinkStatusEnum> $status pending until the client finishes or leaves the flow, or the link expires. While the link is valid, exited and expired can still turn completed when the client comes back and connects. One of the following: pending, completed, exited, expired
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var ?string $url Page that runs the bank connection flow; open it in a new tab or window, never in an iframe. Only while the link is pending.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?string $connectionId For an update link, the connection it refreshes.
     */
    #[JsonProperty('connection_id')]
    public ?string $connectionId;

    /**
     * @var ?string $duplicateConnectionId Set when the client connected the same bank accounts they had already connected: nothing new was kept, and this existing connection stays in use. Refresh it when its can_refresh is true.
     */
    #[JsonProperty('duplicate_connection_id')]
    public ?string $duplicateConnectionId;

    /**
     * @var array<value-of<BankConnectionFeatureEnum>> $features Data the client is asked to share.
     */
    #[JsonProperty('features'), ArrayType(['string'])]
    public array $features;

    /**
     * @var DateTime $expiresAt When the link stops working.
     */
    #[JsonProperty('expires_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $expiresAt;

    /**
     * @var ?DateTime $completedAt When the client first finished the flow; a later session on the same link does not move it.
     */
    #[JsonProperty('completed_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $completedAt;

    /**
     * @var DateTime $createdAt When the link was created.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @param array{
     *   id: string,
     *   clientId: string,
     *   linkType: value-of<BankConnectionLinkTypeEnum>,
     *   status: value-of<BankConnectionLinkStatusEnum>,
     *   features: array<value-of<BankConnectionFeatureEnum>>,
     *   expiresAt: DateTime,
     *   createdAt: DateTime,
     *   url?: ?string,
     *   connectionId?: ?string,
     *   duplicateConnectionId?: ?string,
     *   completedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->clientId = $values['clientId'];
        $this->linkType = $values['linkType'];
        $this->status = $values['status'];
        $this->url = $values['url'] ?? null;
        $this->connectionId = $values['connectionId'] ?? null;
        $this->duplicateConnectionId = $values['duplicateConnectionId'] ?? null;
        $this->features = $values['features'];
        $this->expiresAt = $values['expiresAt'];
        $this->completedAt = $values['completedAt'] ?? null;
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
