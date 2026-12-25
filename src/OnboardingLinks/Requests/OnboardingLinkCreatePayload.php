<?php

namespace Voltaria\OnboardingLinks\Requests;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Types\OnboardingLinkPersonTypeEnum;
use Voltaria\Core\Json\JsonProperty;
use Voltaria\Types\OnboardingLinkNewPersonPayload;
use Voltaria\Types\OnboardingLinkStepTypeEnum;
use Voltaria\Core\Types\ArrayType;
use Voltaria\Types\OnboardingLinkShareMethodEnum;

class OnboardingLinkCreatePayload extends JsonSerializableType
{
    /**
     * @var ?value-of<OnboardingLinkPersonTypeEnum> $personType Whether `person_id` refers to a `contact` or a `client_user`. Required when `person_id` is given.
     */
    #[JsonProperty('person_type')]
    public ?string $personType;

    /**
     * @var ?string $personId ID of an existing contact or client portal user of this client. Mutually exclusive with `new_person`.
     */
    #[JsonProperty('person_id')]
    public ?string $personId;

    /**
     * @var ?OnboardingLinkNewPersonPayload $newPerson Details of a new person to save as a contact of the client. Mutually exclusive with `person_id`.
     */
    #[JsonProperty('new_person')]
    public ?OnboardingLinkNewPersonPayload $newPerson;

    /**
     * @var array<value-of<OnboardingLinkStepTypeEnum>> $steps One or more steps to include on the link: `id_verification`, `open_banking` and/or `repayments`.
     */
    #[JsonProperty('steps'), ArrayType(['string'])]
    public array $steps;

    /**
     * @var ?value-of<OnboardingLinkShareMethodEnum> $shareMethod How the link is shared: `email` or `copy_link`.
     */
    #[JsonProperty('share_method')]
    public ?string $shareMethod;

    /**
     * @var ?string $language Language code (BCP 47 locale) from the partner's configured client portal languages. Defaults to the partner's default language when omitted.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $personalNote Optional personal note shown at the top of the email.
     */
    #[JsonProperty('personal_note')]
    public ?string $personalNote;

    /**
     * @param array{
     *   steps: array<value-of<OnboardingLinkStepTypeEnum>>,
     *   personType?: ?value-of<OnboardingLinkPersonTypeEnum>,
     *   personId?: ?string,
     *   newPerson?: ?OnboardingLinkNewPersonPayload,
     *   shareMethod?: ?value-of<OnboardingLinkShareMethodEnum>,
     *   language?: ?string,
     *   personalNote?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->personType = $values['personType'] ?? null;
        $this->personId = $values['personId'] ?? null;
        $this->newPerson = $values['newPerson'] ?? null;
        $this->steps = $values['steps'];
        $this->shareMethod = $values['shareMethod'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->personalNote = $values['personalNote'] ?? null;
    }
}
