<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;
use Payabli\Core\Types\Union;

/**
 * A device you can order.
 */
class DeviceOrderCatalogItem extends JsonSerializableType
{
    /**
     * @var int $id The device ID. Send it as `deviceProfileId` in the order's `lines`.
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $profileCode A text identifier for the device.
     */
    #[JsonProperty('profileCode')]
    public string $profileCode;

    /**
     * @var string $name The device's display name.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var string $make The device manufacturer.
     */
    #[JsonProperty('make')]
    public string $make;

    /**
     * @var string $model The device model.
     */
    #[JsonProperty('model')]
    public string $model;

    /**
     * @var ?string $description A description of the device.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var array<string> $images Images of the device.
     */
    #[JsonProperty('images'), ArrayType(['string'])]
    public array $images;

    /**
     * @var ?array<string, ?string> $specifications The device's specifications, as pairs of names and values.
     */
    #[JsonProperty('specifications'), ArrayType(['string' => new Union('string', 'null')])]
    public ?array $specifications;

    /**
     * @var float $retailCost The price of one unit of the device.
     */
    #[JsonProperty('retailCost')]
    public float $retailCost;

    /**
     * @var float $shippingRate The shipping cost for the device.
     */
    #[JsonProperty('shippingRate')]
    public float $shippingRate;

    /**
     * @var int $shippingDays The estimated number of days to ship the device.
     */
    #[JsonProperty('shippingDays')]
    public int $shippingDays;

    /**
     * @var bool $supportsBillToPaypoint Reserved for future use. Ignore this field.
     */
    #[JsonProperty('supportsBillToPaypoint')]
    public bool $supportsBillToPaypoint;

    /**
     * @param array{
     *   id: int,
     *   profileCode: string,
     *   name: string,
     *   make: string,
     *   model: string,
     *   images: array<string>,
     *   retailCost: float,
     *   shippingRate: float,
     *   shippingDays: int,
     *   supportsBillToPaypoint: bool,
     *   description?: ?string,
     *   specifications?: ?array<string, ?string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->profileCode = $values['profileCode'];
        $this->name = $values['name'];
        $this->make = $values['make'];
        $this->model = $values['model'];
        $this->description = $values['description'] ?? null;
        $this->images = $values['images'];
        $this->specifications = $values['specifications'] ?? null;
        $this->retailCost = $values['retailCost'];
        $this->shippingRate = $values['shippingRate'];
        $this->shippingDays = $values['shippingDays'];
        $this->supportsBillToPaypoint = $values['supportsBillToPaypoint'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
