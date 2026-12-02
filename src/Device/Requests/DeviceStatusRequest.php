<?php

namespace Payabli\Device\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

class DeviceStatusRequest extends JsonSerializableType
{
    /**
     * The status to move the device to:
     *
     * - `0`: Inactive. Deactivates the device.
     * - `1`: Active. Activates a deactivated device.
     *
     * @var int $deviceStatus
     */
    #[JsonProperty('deviceStatus')]
    public int $deviceStatus;

    /**
     * @param array{
     *   deviceStatus: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->deviceStatus = $values['deviceStatus'];
    }
}
