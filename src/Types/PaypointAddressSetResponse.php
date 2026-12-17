<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * A location's own addresses and the address Payabli uses for the location.
 */
class PaypointAddressSetResponse extends JsonSerializableType
{
    /**
     * @var array<PaypointAddressResponse> $addresses The location's own addresses, from 0 to 5.
     */
    #[JsonProperty('addresses'), ArrayType([PaypointAddressResponse::class])]
    public array $addresses;

    /**
     * The address Payabli uses for the location: the location's own
     * complete `physical` address, or else the business's complete legal
     * address. Payabli uses it as the paypoint's address elsewhere in the
     * API, on printed checks, and for payouts. `null` when neither address
     * is complete.
     *
     * @var ?BusinessAddressResponse $locationAddress
     */
    #[JsonProperty('locationAddress')]
    public ?BusinessAddressResponse $locationAddress;

    /**
     * Where `locationAddress` comes from: `paypoint` for the location's own
     * `physical` address, or `business` for the business's legal address.
     * `null` when there's no location address.
     *
     * @var ?value-of<PaypointAddressSetResponseLocationSource> $locationSource
     */
    #[JsonProperty('locationSource')]
    public ?string $locationSource;

    /**
     * @var PaypointAddressLinks $links Hypermedia links for the location's addresses.
     */
    #[JsonProperty('_links')]
    public PaypointAddressLinks $links;

    /**
     * @param array{
     *   addresses: array<PaypointAddressResponse>,
     *   links: PaypointAddressLinks,
     *   locationAddress?: ?BusinessAddressResponse,
     *   locationSource?: ?value-of<PaypointAddressSetResponseLocationSource>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->addresses = $values['addresses'];
        $this->locationAddress = $values['locationAddress'] ?? null;
        $this->locationSource = $values['locationSource'] ?? null;
        $this->links = $values['links'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
