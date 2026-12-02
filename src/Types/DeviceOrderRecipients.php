<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * The organizations and paypoints you can order devices for.
 */
class DeviceOrderRecipients extends JsonSerializableType
{
    /**
     * @var array<DeviceOrderRecipientOrganization> $organizations The organizations you can order devices for.
     */
    #[JsonProperty('organizations'), ArrayType([DeviceOrderRecipientOrganization::class])]
    public array $organizations;

    /**
     * @var array<DeviceOrderRecipientPaypoint> $paypoints The paypoints you can order devices for.
     */
    #[JsonProperty('paypoints'), ArrayType([DeviceOrderRecipientPaypoint::class])]
    public array $paypoints;

    /**
     * @param array{
     *   organizations: array<DeviceOrderRecipientOrganization>,
     *   paypoints: array<DeviceOrderRecipientPaypoint>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->organizations = $values['organizations'];
        $this->paypoints = $values['paypoints'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
