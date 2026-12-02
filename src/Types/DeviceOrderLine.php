<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * One device in the order and how many units to order.
 */
class DeviceOrderLine extends JsonSerializableType
{
    /**
     * @var int $deviceProfileId The ID of the device, from the device catalog.
     */
    #[JsonProperty('deviceProfileId')]
    public int $deviceProfileId;

    /**
     * @var int $quantity The number of units to order.
     */
    #[JsonProperty('quantity')]
    public int $quantity;

    /**
     * @param array{
     *   deviceProfileId: int,
     *   quantity: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->deviceProfileId = $values['deviceProfileId'];
        $this->quantity = $values['quantity'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
