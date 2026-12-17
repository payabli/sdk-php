<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Changes to the business's legal address. Send only the parts you want
 * to change. Payabli merges them over the stored legal address. A part
 * you send can't be blank. A new legal address also becomes the address
 * of each location that doesn't have its own `physical` address.
 */
class LegalAddressUpdate extends JsonSerializableType
{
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
     * @var ?string $country The two-character ISO country code, such as `US`.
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
