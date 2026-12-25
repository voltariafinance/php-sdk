<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;

class RoleResponse extends JsonSerializableType
{
    /**
     * @var string $id The role's ID.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $name The role's name.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var string $type The role's type: `owner`, `admin` or `viewer`.
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   type: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->type = $values['type'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
