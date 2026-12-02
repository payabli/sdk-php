<?php

namespace Payabli\DeviceOrder\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

class CancelDeviceOrderRequest extends JsonSerializableType
{
    /**
     * @var ?string $reason An optional reason for canceling the order.
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @param array{
     *   reason?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->reason = $values['reason'] ?? null;
    }
}
