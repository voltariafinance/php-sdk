<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;
use Voltaria\Core\Types\ArrayType;

class OnboardingLinkCreateResponse extends JsonSerializableType
{
    /**
     * @var string $id Onboarding link ID.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $clientId ID of the client this link belongs to.
     */
    #[JsonProperty('client_id')]
    public string $clientId;

    /**
     * @var value-of<OnboardingLinkPersonTypeEnum> $personType Whether the person is a `contact` or `client_user`.
     */
    #[JsonProperty('person_type')]
    public string $personType;

    /**
     * @var string $personId ID of the contact or client portal user.
     */
    #[JsonProperty('person_id')]
    public string $personId;

    /**
     * @var string $personName Full name of the person.
     */
    #[JsonProperty('person_name')]
    public string $personName;

    /**
     * @var string $personFirstName First name of the person.
     */
    #[JsonProperty('person_first_name')]
    public string $personFirstName;

    /**
     * @var ?string $personLastName Last name of the person.
     */
    #[JsonProperty('person_last_name')]
    public ?string $personLastName;

    /**
     * @var ?string $personEmail Email address of the person.
     */
    #[JsonProperty('person_email')]
    public ?string $personEmail;

    /**
     * @var ?string $personPhone Phone number of the person.
     */
    #[JsonProperty('person_phone')]
    public ?string $personPhone;

    /**
     * @var value-of<OnboardingLinkStatusEnum> $status Current link state: `sent`, `in_progress`, `completed`, `cancelled`, or `expired`.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var value-of<OnboardingLinkShareMethodEnum> $shareMethod How the link was shared: `email` or `copy_link`.
     */
    #[JsonProperty('share_method')]
    public string $shareMethod;

    /**
     * @var string $language Language (BCP 47 locale) selected for the email and link page.
     */
    #[JsonProperty('language')]
    public string $language;

    /**
     * @var value-of<OnboardingLinkSourceEnum> $createdVia Where the link was created: `console`, `partner_portal`, or `partner_api`.
     */
    #[JsonProperty('created_via')]
    public string $createdVia;

    /**
     * @var ?string $createdByName Display name of the user who created the link, when available.
     */
    #[JsonProperty('created_by_name')]
    public ?string $createdByName;

    /**
     * @var DateTime $createdAt When the link was created.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @var DateTime $expiresAt When the link expires (30 days from creation).
     */
    #[JsonProperty('expires_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $expiresAt;

    /**
     * @var ?DateTime $firstOpenedAt When the person first opened the link.
     */
    #[JsonProperty('first_opened_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $firstOpenedAt;

    /**
     * @var ?DateTime $completedAt When all steps on the link completed.
     */
    #[JsonProperty('completed_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $completedAt;

    /**
     * @var ?DateTime $expiredAt When the link was marked expired.
     */
    #[JsonProperty('expired_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $expiredAt;

    /**
     * @var ?DateTime $cancelledAt When the link was cancelled or replaced.
     */
    #[JsonProperty('cancelled_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $cancelledAt;

    /**
     * @var ?value-of<OnboardingLinkCancelReasonEnum> $cancelReason Why a cancelled link was cancelled (`manual` or `replaced`).
     */
    #[JsonProperty('cancel_reason')]
    public ?string $cancelReason;

    /**
     * @var ?int $remindersSentCount Number of reminder emails sent for this link.
     */
    #[JsonProperty('reminders_sent_count')]
    public ?int $remindersSentCount;

    /**
     * @var ?DateTime $lastRemindedAt When the most recent reminder email was sent.
     */
    #[JsonProperty('last_reminded_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastRemindedAt;

    /**
     * @var ?array<OnboardingLinkStepResponse> $steps Steps included on this link with their current states.
     */
    #[JsonProperty('steps'), ArrayType([OnboardingLinkStepResponse::class])]
    public ?array $steps;

    /**
     * @var ?OnboardingLinkActivityResponse $latestActivity Most recent activity entry on this link.
     */
    #[JsonProperty('latest_activity')]
    public ?OnboardingLinkActivityResponse $latestActivity;

    /**
     * @var string $url Full no-login link address on the partner's client portal.
     */
    #[JsonProperty('url')]
    public string $url;

    /**
     * @var ?string $personalNote Optional personal note included when the link was emailed.
     */
    #[JsonProperty('personal_note')]
    public ?string $personalNote;

    /**
     * @var ?string $replacesLinkId Earlier open link for this person replaced by this link, if any.
     */
    #[JsonProperty('replaces_link_id')]
    public ?string $replacesLinkId;

    /**
     * @var ?array<OnboardingLinkActivityResponse> $activities Activity history for this link, newest first.
     */
    #[JsonProperty('activities'), ArrayType([OnboardingLinkActivityResponse::class])]
    public ?array $activities;

    /**
     * @var ?string $cancelledLinkId ID of an earlier open link for the same person that was cancelled when this link was created, or null when none existed.
     */
    #[JsonProperty('cancelled_link_id')]
    public ?string $cancelledLinkId;

    /**
     * @param array{
     *   id: string,
     *   clientId: string,
     *   personType: value-of<OnboardingLinkPersonTypeEnum>,
     *   personId: string,
     *   personName: string,
     *   personFirstName: string,
     *   status: value-of<OnboardingLinkStatusEnum>,
     *   shareMethod: value-of<OnboardingLinkShareMethodEnum>,
     *   language: string,
     *   createdVia: value-of<OnboardingLinkSourceEnum>,
     *   createdAt: DateTime,
     *   expiresAt: DateTime,
     *   url: string,
     *   personLastName?: ?string,
     *   personEmail?: ?string,
     *   personPhone?: ?string,
     *   createdByName?: ?string,
     *   firstOpenedAt?: ?DateTime,
     *   completedAt?: ?DateTime,
     *   expiredAt?: ?DateTime,
     *   cancelledAt?: ?DateTime,
     *   cancelReason?: ?value-of<OnboardingLinkCancelReasonEnum>,
     *   remindersSentCount?: ?int,
     *   lastRemindedAt?: ?DateTime,
     *   steps?: ?array<OnboardingLinkStepResponse>,
     *   latestActivity?: ?OnboardingLinkActivityResponse,
     *   personalNote?: ?string,
     *   replacesLinkId?: ?string,
     *   activities?: ?array<OnboardingLinkActivityResponse>,
     *   cancelledLinkId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->clientId = $values['clientId'];
        $this->personType = $values['personType'];
        $this->personId = $values['personId'];
        $this->personName = $values['personName'];
        $this->personFirstName = $values['personFirstName'];
        $this->personLastName = $values['personLastName'] ?? null;
        $this->personEmail = $values['personEmail'] ?? null;
        $this->personPhone = $values['personPhone'] ?? null;
        $this->status = $values['status'];
        $this->shareMethod = $values['shareMethod'];
        $this->language = $values['language'];
        $this->createdVia = $values['createdVia'];
        $this->createdByName = $values['createdByName'] ?? null;
        $this->createdAt = $values['createdAt'];
        $this->expiresAt = $values['expiresAt'];
        $this->firstOpenedAt = $values['firstOpenedAt'] ?? null;
        $this->completedAt = $values['completedAt'] ?? null;
        $this->expiredAt = $values['expiredAt'] ?? null;
        $this->cancelledAt = $values['cancelledAt'] ?? null;
        $this->cancelReason = $values['cancelReason'] ?? null;
        $this->remindersSentCount = $values['remindersSentCount'] ?? null;
        $this->lastRemindedAt = $values['lastRemindedAt'] ?? null;
        $this->steps = $values['steps'] ?? null;
        $this->latestActivity = $values['latestActivity'] ?? null;
        $this->url = $values['url'];
        $this->personalNote = $values['personalNote'] ?? null;
        $this->replacesLinkId = $values['replacesLinkId'] ?? null;
        $this->activities = $values['activities'] ?? null;
        $this->cancelledLinkId = $values['cancelledLinkId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
