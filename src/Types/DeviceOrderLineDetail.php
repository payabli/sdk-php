<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * One device on an order.
 */
class DeviceOrderLineDetail extends JsonSerializableType
{
    /**
     * @var int $id The line's internal ID.
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var int $deviceProfileId The ID of the device, from the device catalog.
     */
    #[JsonProperty('deviceProfileId')]
    public int $deviceProfileId;

    /**
     * @var string $profileCode The device's code in the catalog.
     */
    #[JsonProperty('profileCode')]
    public string $profileCode;

    /**
     * @var string $name The device's name.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var string $make The device's manufacturer.
     */
    #[JsonProperty('make')]
    public string $make;

    /**
     * @var string $model The device's model.
     */
    #[JsonProperty('model')]
    public string $model;

    /**
     * @var int $quantity The number of units ordered.
     */
    #[JsonProperty('quantity')]
    public int $quantity;

    /**
     * @var float $unitPrice The price of one unit.
     */
    #[JsonProperty('unitPrice')]
    public float $unitPrice;

    /**
     * @var float $unitShipping The shipping cost for one unit.
     */
    #[JsonProperty('unitShipping')]
    public float $unitShipping;

    /**
     * @var int $shippingDays The estimated number of days to ship the device.
     */
    #[JsonProperty('shippingDays')]
    public int $shippingDays;

    /**
     * @var float $lineTotal The line total, including shipping.
     */
    #[JsonProperty('lineTotal')]
    public float $lineTotal;

    /**
     * The serial numbers of the units shipped for this line. Empty until
     * Payabli ships the order.
     *
     * @var array<string> $serials
     */
    #[JsonProperty('serials'), ArrayType(['string'])]
    public array $serials;

    /**
     * @param array{
     *   id: int,
     *   deviceProfileId: int,
     *   profileCode: string,
     *   name: string,
     *   make: string,
     *   model: string,
     *   quantity: int,
     *   unitPrice: float,
     *   unitShipping: float,
     *   shippingDays: int,
     *   lineTotal: float,
     *   serials: array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->deviceProfileId = $values['deviceProfileId'];
        $this->profileCode = $values['profileCode'];
        $this->name = $values['name'];
        $this->make = $values['make'];
        $this->model = $values['model'];
        $this->quantity = $values['quantity'];
        $this->unitPrice = $values['unitPrice'];
        $this->unitShipping = $values['unitShipping'];
        $this->shippingDays = $values['shippingDays'];
        $this->lineTotal = $values['lineTotal'];
        $this->serials = $values['serials'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
