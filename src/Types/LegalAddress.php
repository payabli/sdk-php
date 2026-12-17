<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * The business's legal address. A business has one address, its legal
 * address, so this object has no `type`. When you send it,
 * `addressLine1`, `cityLocality`, `stateProvince`, `postalCode`, and
 * `country` are required. The card processor registers the business at
 * this address. A location's own addresses, such as its physical or
 * mailing address, belong to its paypoint. See
 * [Replace a paypoint's addresses](/developers/api-reference/paypoints/replace-paypoint-addresses).
 */
class LegalAddress extends JsonSerializableType
{
    /**
     * @var ?value-of<BusinessAddressLocation> $location The physical use of the address.
     */
    #[JsonProperty('location')]
    public ?string $location;

    /**
     * @var string $addressLine1 The first line of the street address.
     */
    #[JsonProperty('addressLine1')]
    public string $addressLine1;

    /**
     * @var ?string $addressLine2 The second line of the street address.
     */
    #[JsonProperty('addressLine2')]
    public ?string $addressLine2;

    /**
     * @var string $cityLocality The city or locality.
     */
    #[JsonProperty('cityLocality')]
    public string $cityLocality;

    /**
     * @var string $stateProvince The state or province.
     */
    #[JsonProperty('stateProvince')]
    public string $stateProvince;

    /**
     * @var string $postalCode The postal or ZIP code.
     */
    #[JsonProperty('postalCode')]
    public string $postalCode;

    /**
     * @var string $country The two-character ISO country code, such as `US`.
     */
    #[JsonProperty('country')]
    public string $country;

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
     *   addressLine1: string,
     *   cityLocality: string,
     *   stateProvince: string,
     *   postalCode: string,
     *   country: string,
     *   location?: ?value-of<BusinessAddressLocation>,
     *   addressLine2?: ?string,
     *   floor?: ?string,
     *   suiteApartNumber?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->location = $values['location'] ?? null;
        $this->addressLine1 = $values['addressLine1'];
        $this->addressLine2 = $values['addressLine2'] ?? null;
        $this->cityLocality = $values['cityLocality'];
        $this->stateProvince = $values['stateProvince'];
        $this->postalCode = $values['postalCode'];
        $this->country = $values['country'];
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
