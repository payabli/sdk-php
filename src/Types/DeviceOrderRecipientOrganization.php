<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * An organization you can order devices for.
 */
class DeviceOrderRecipientOrganization extends JsonSerializableType
{
    /**
     * @var int $id The organization ID. Send it as `organizationId` in the order request.
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $name The organization's name.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $entryName The organization's entry name. `null` when the organization has no entry name.
     */
    #[JsonProperty('entryName')]
    public ?string $entryName;

    /**
     * @var int $parentId The ID of the organization's parent organization.
     */
    #[JsonProperty('parentId')]
    public int $parentId;

    /**
     * @var bool $deviceOrderingEnabled Whether device ordering is enabled for the organization.
     */
    #[JsonProperty('deviceOrderingEnabled')]
    public bool $deviceOrderingEnabled;

    /**
     * @param array{
     *   id: int,
     *   name: string,
     *   parentId: int,
     *   deviceOrderingEnabled: bool,
     *   entryName?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->entryName = $values['entryName'] ?? null;
        $this->parentId = $values['parentId'];
        $this->deviceOrderingEnabled = $values['deviceOrderingEnabled'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
