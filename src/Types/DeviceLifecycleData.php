<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * The device and its status after the request.
 */
class DeviceLifecycleData extends JsonSerializableType
{
    /**
     * @var string $deviceId The device's ID.
     */
    #[JsonProperty('deviceId')]
    public string $deviceId;

    /**
     * The device's lifecycle status after the request:
     *
     * - `0`: Inactive
     * - `1`: Active
     * - `4`: Unregistering
     * - `5`: Unregistered
     *
     * @var int $deviceStatus
     */
    #[JsonProperty('deviceStatus')]
    public int $deviceStatus;

    /**
     * The ID of the command Payabli sent to the device. Returned only when
     * the request sends a command to the device, such as when you start an
     * unregistration. Otherwise `null`.
     *
     * @var ?string $correlationId
     */
    #[JsonProperty('correlationId')]
    public ?string $correlationId;

    /**
     * @var string $message A short description of what happened, such as `Device deactivated`.
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @param array{
     *   deviceId: string,
     *   deviceStatus: int,
     *   message: string,
     *   correlationId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->deviceId = $values['deviceId'];
        $this->deviceStatus = $values['deviceStatus'];
        $this->correlationId = $values['correlationId'] ?? null;
        $this->message = $values['message'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
