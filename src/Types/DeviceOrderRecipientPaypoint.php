<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * A paypoint you can order devices for.
 */
class DeviceOrderRecipientPaypoint extends JsonSerializableType
{
    /**
     * @var int $id The paypoint ID.
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $name The paypoint's name.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $entryName The paypoint's entry name. Send it as `entryName` in the order request. `null` when the paypoint has no entry name.
     */
    #[JsonProperty('entryName')]
    public ?string $entryName;

    /**
     * @var int $organizationId The ID of the paypoint's parent organization.
     */
    #[JsonProperty('organizationId')]
    public int $organizationId;

    /**
     * @param array{
     *   id: int,
     *   name: string,
     *   organizationId: int,
     *   entryName?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->entryName = $values['entryName'] ?? null;
        $this->organizationId = $values['organizationId'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
