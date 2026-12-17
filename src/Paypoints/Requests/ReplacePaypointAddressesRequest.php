<?php

namespace Payabli\Paypoints\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Types\PaypointAddressRequest;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

class ReplacePaypointAddressesRequest extends JsonSerializableType
{
    /**
     * From 0 to 5 addresses, with at most one of each type. This set
     * replaces all of the location's own addresses. Send an empty array to
     * remove them all.
     *
     * @var array<PaypointAddressRequest> $addresses
     */
    #[JsonProperty('addresses'), ArrayType([PaypointAddressRequest::class])]
    public array $addresses;

    /**
     * @param array{
     *   addresses: array<PaypointAddressRequest>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->addresses = $values['addresses'];
    }
}
