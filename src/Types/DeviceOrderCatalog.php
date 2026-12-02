<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * The devices you can order and the options for ordering them.
 */
class DeviceOrderCatalog extends JsonSerializableType
{
    /**
     * @var array<DeviceOrderCatalogItem> $items The devices you can order.
     */
    #[JsonProperty('items'), ArrayType([DeviceOrderCatalogItem::class])]
    public array $items;

    /**
     * The payment options for device orders. The list can include options
     * that aren't available, so show only the options where `enabled` is
     * `true`.
     *
     * @var array<DeviceOrderCatalogPaymentOption> $paymentOptions
     */
    #[JsonProperty('paymentOptions'), ArrayType([DeviceOrderCatalogPaymentOption::class])]
    public array $paymentOptions;

    /**
     * The URL of the device ordering terms. Show these terms to the person
     * placing the order, and send `termsAccepted: true` only after they
     * accept them.
     *
     * @var string $termsUrl
     */
    #[JsonProperty('termsUrl')]
    public string $termsUrl;

    /**
     * @var array<string> $carriers The shipping carriers Payabli uses to ship device orders.
     */
    #[JsonProperty('carriers'), ArrayType(['string'])]
    public array $carriers;

    /**
     * @param array{
     *   items: array<DeviceOrderCatalogItem>,
     *   paymentOptions: array<DeviceOrderCatalogPaymentOption>,
     *   termsUrl: string,
     *   carriers: array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->items = $values['items'];
        $this->paymentOptions = $values['paymentOptions'];
        $this->termsUrl = $values['termsUrl'];
        $this->carriers = $values['carriers'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
