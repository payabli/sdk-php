<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * An address as Payabli returns it.
 */
class BusinessAddressResponse extends JsonSerializableType
{
    /**
     * @var ?string $businessAddressReference The reference of the business's address. `null` on a location's own address.
     */
    #[JsonProperty('businessAddressReference')]
    public ?string $businessAddressReference;

    /**
     * @var ?value-of<AddressType> $type The address role.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?value-of<BusinessAddressLocation> $location The physical use of the address.
     */
    #[JsonProperty('location')]
    public ?string $location;

    /**
     * @var ?string $addressLine1 The first line of the street address.
     */
    #[JsonProperty('addressLine1')]
    public ?string $addressLine1;

    /**
     * @var ?string $addressLine2 The second line of the street address.
     */
    #[JsonProperty('addressLine2')]
    public ?string $addressLine2;

    /**
     * @var ?string $cityLocality The city or locality.
     */
    #[JsonProperty('cityLocality')]
    public ?string $cityLocality;

    /**
     * @var ?string $stateProvince The state or province.
     */
    #[JsonProperty('stateProvince')]
    public ?string $stateProvince;

    /**
     * @var ?string $postalCode The postal or ZIP code.
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @var ?string $country The two-character ISO country code.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $floor The floor, if applicable.
     */
    #[JsonProperty('floor')]
    public ?string $floor;

    /**
     * @var ?string $suiteApartNumber The suite or apartment number, if applicable.
     */
    #[JsonProperty('suiteApartNumber')]
    public ?string $suiteApartNumber;

    /**
     * @param array{
     *   businessAddressReference?: ?string,
     *   type?: ?value-of<AddressType>,
     *   location?: ?value-of<BusinessAddressLocation>,
     *   addressLine1?: ?string,
     *   addressLine2?: ?string,
     *   cityLocality?: ?string,
     *   stateProvince?: ?string,
     *   postalCode?: ?string,
     *   country?: ?string,
     *   floor?: ?string,
     *   suiteApartNumber?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->businessAddressReference = $values['businessAddressReference'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->location = $values['location'] ?? null;
        $this->addressLine1 = $values['addressLine1'] ?? null;
        $this->addressLine2 = $values['addressLine2'] ?? null;
        $this->cityLocality = $values['cityLocality'] ?? null;
        $this->stateProvince = $values['stateProvince'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->floor = $values['floor'] ?? null;
        $this->suiteApartNumber = $values['suiteApartNumber'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
