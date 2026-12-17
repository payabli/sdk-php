<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * A business's legal address and the locations that have their own addresses.
 */
class BusinessAddressesResponse extends JsonSerializableType
{
    /**
     * @var ?BusinessAddressResponse $legalAddress The business's legal address. `null` when the business doesn't have one.
     */
    #[JsonProperty('legalAddress')]
    public ?BusinessAddressResponse $legalAddress;

    /**
     * The business's locations that have their own addresses, oldest first.
     * A location without its own addresses isn't listed.
     *
     * @var array<BusinessLocationAddresses> $locations
     */
    #[JsonProperty('locations'), ArrayType([BusinessLocationAddresses::class])]
    public array $locations;

    /**
     * @param array{
     *   locations: array<BusinessLocationAddresses>,
     *   legalAddress?: ?BusinessAddressResponse,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->legalAddress = $values['legalAddress'] ?? null;
        $this->locations = $values['locations'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
