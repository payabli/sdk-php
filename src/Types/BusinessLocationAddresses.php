<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * A location (paypoint) of the business and its own addresses.
 */
class BusinessLocationAddresses extends JsonSerializableType
{
    /**
     * @var string $paypointReference The paypoint reference.
     */
    #[JsonProperty('paypointReference')]
    public string $paypointReference;

    /**
     * @var ?string $dbaName The name the location does business as (DBA).
     */
    #[JsonProperty('dbaName')]
    public ?string $dbaName;

    /**
     * @var array<PaypointAddressResponse> $addresses The location's own addresses.
     */
    #[JsonProperty('addresses'), ArrayType([PaypointAddressResponse::class])]
    public array $addresses;

    /**
     * @param array{
     *   paypointReference: string,
     *   addresses: array<PaypointAddressResponse>,
     *   dbaName?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->paypointReference = $values['paypointReference'];
        $this->dbaName = $values['dbaName'] ?? null;
        $this->addresses = $values['addresses'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
