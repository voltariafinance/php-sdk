<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;

class OnboardingLinkNewPersonPayload extends JsonSerializableType
{
    /**
     * @var string $firstName First name of the new person to save as a client contact.
     */
    #[JsonProperty('first_name')]
    public string $firstName;

    /**
     * @var string $lastName Last name of the new person.
     */
    #[JsonProperty('last_name')]
    public string $lastName;

    /**
     * @var string $email Email address of the new person.
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var ?string $phone Phone number of the new person.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $role Optional role or contact label for the new contact. Left neutral when omitted.
     */
    #[JsonProperty('role')]
    public ?string $role;

    /**
     * @param array{
     *   firstName: string,
     *   lastName: string,
     *   email: string,
     *   phone?: ?string,
     *   role?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->firstName = $values['firstName'];
        $this->lastName = $values['lastName'];
        $this->email = $values['email'];
        $this->phone = $values['phone'] ?? null;
        $this->role = $values['role'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
