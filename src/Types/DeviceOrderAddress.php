<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * A postal address for billing or shipping.
 */
class DeviceOrderAddress extends JsonSerializableType
{
    /**
     * @var ?string $name The recipient's name, when it's different from the contact name.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $company The company name printed on the invoice and shipping label.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var string $line1 The street address.
     */
    #[JsonProperty('line1')]
    public string $line1;

    /**
     * @var ?string $line2 The suite, floor, or unit.
     */
    #[JsonProperty('line2')]
    public ?string $line2;

    /**
     * @var string $city The city.
     */
    #[JsonProperty('city')]
    public string $city;

    /**
     * @var string $state The state or province.
     */
    #[JsonProperty('state')]
    public string $state;

    /**
     * @var string $zip The postal code.
     */
    #[JsonProperty('zip')]
    public string $zip;

    /**
     * @var ?string $country The two-letter ISO 3166-1 alpha-2 country code. Defaults to `US`.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @param array{
     *   line1: string,
     *   city: string,
     *   state: string,
     *   zip: string,
     *   name?: ?string,
     *   company?: ?string,
     *   line2?: ?string,
     *   country?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'] ?? null;
        $this->company = $values['company'] ?? null;
        $this->line1 = $values['line1'];
        $this->line2 = $values['line2'] ?? null;
        $this->city = $values['city'];
        $this->state = $values['state'];
        $this->zip = $values['zip'];
        $this->country = $values['country'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
