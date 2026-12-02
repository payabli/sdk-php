<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use DateTime;
use Payabli\Core\Types\Date;

/**
 * One device order in a list.
 */
class DeviceOrderQueryRecord extends JsonSerializableType
{
    /**
     * @var int $id The order's internal ID.
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $orderNumber The order number.
     */
    #[JsonProperty('orderNumber')]
    public string $orderNumber;

    /**
     * @var value-of<DeviceOrderStatus> $status
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var DateTime $orderDate When the order was placed, in UTC.
     */
    #[JsonProperty('orderDate'), Date(Date::TYPE_DATETIME)]
    public DateTime $orderDate;

    /**
     * @var int $organizationId The ID of the organization the order is for.
     */
    #[JsonProperty('organizationId')]
    public int $organizationId;

    /**
     * @var string $organizationName The name of the organization the order is for.
     */
    #[JsonProperty('organizationName')]
    public string $organizationName;

    /**
     * @var ?int $paypointId The ID of the paypoint the devices are for. `null` for an organization-level order.
     */
    #[JsonProperty('paypointId')]
    public ?int $paypointId;

    /**
     * @var ?string $paypointName The name of the paypoint the devices are for. `null` for an organization-level order.
     */
    #[JsonProperty('paypointName')]
    public ?string $paypointName;

    /**
     * @var ?string $entryName The entry name of the paypoint the devices are for. `null` for an organization-level order.
     */
    #[JsonProperty('entryName')]
    public ?string $entryName;

    /**
     * @var int $units The total number of units on the order.
     */
    #[JsonProperty('units')]
    public int $units;

    /**
     * @var string $deviceSummary A summary of the devices on the order, for example `1 × Ingenico DX6000`.
     */
    #[JsonProperty('deviceSummary')]
    public string $deviceSummary;

    /**
     * @var float $deviceSubtotal The total price of the devices, before shipping.
     */
    #[JsonProperty('deviceSubtotal')]
    public float $deviceSubtotal;

    /**
     * @var float $shippingTotal The total shipping cost.
     */
    #[JsonProperty('shippingTotal')]
    public float $shippingTotal;

    /**
     * @var float $total The order total, including shipping.
     */
    #[JsonProperty('total')]
    public float $total;

    /**
     * @var string $currency The currency of the order's amounts.
     */
    #[JsonProperty('currency')]
    public string $currency;

    /**
     * @var value-of<DeviceOrderPaymentOption> $paymentOption
     */
    #[JsonProperty('paymentOption')]
    public string $paymentOption;

    /**
     * @var value-of<DeviceOrderPaymentStatus> $paymentStatus
     */
    #[JsonProperty('paymentStatus')]
    public string $paymentStatus;

    /**
     * @var ?DateTime $paidAt When the order was paid, in UTC.
     */
    #[JsonProperty('paidAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $paidAt;

    /**
     * @var string $invoiceNumber The number of the invoice Payabli created for the order.
     */
    #[JsonProperty('invoiceNumber')]
    public string $invoiceNumber;

    /**
     * @var string $billTo The billing address, as one line of text.
     */
    #[JsonProperty('billTo')]
    public string $billTo;

    /**
     * @var string $shipTo The shipping address, as one line of text.
     */
    #[JsonProperty('shipTo')]
    public string $shipTo;

    /**
     * @var ?string $trackingCarrier The shipping carrier.
     */
    #[JsonProperty('trackingCarrier')]
    public ?string $trackingCarrier;

    /**
     * @var ?string $trackingNumber The carrier's tracking number.
     */
    #[JsonProperty('trackingNumber')]
    public ?string $trackingNumber;

    /**
     * @var ?DateTime $expectedShipAt When Payabli expects to ship the order, in UTC.
     */
    #[JsonProperty('expectedShipAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $expectedShipAt;

    /**
     * @var ?DateTime $dispatchedAt When Payabli shipped the order, in UTC.
     */
    #[JsonProperty('dispatchedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $dispatchedAt;

    /**
     * @var ?DateTime $deliveredAt When the order was delivered, in UTC.
     */
    #[JsonProperty('deliveredAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $deliveredAt;

    /**
     * @var string $createdBy Who placed the order.
     */
    #[JsonProperty('createdBy')]
    public string $createdBy;

    /**
     * @var string $updatedBy Who last updated the order.
     */
    #[JsonProperty('updatedBy')]
    public string $updatedBy;

    /**
     * @var DateTime $updatedAt When the order was last updated, in UTC.
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $updatedAt;

    /**
     * @param array{
     *   id: int,
     *   orderNumber: string,
     *   status: value-of<DeviceOrderStatus>,
     *   orderDate: DateTime,
     *   organizationId: int,
     *   organizationName: string,
     *   units: int,
     *   deviceSummary: string,
     *   deviceSubtotal: float,
     *   shippingTotal: float,
     *   total: float,
     *   currency: string,
     *   paymentOption: value-of<DeviceOrderPaymentOption>,
     *   paymentStatus: value-of<DeviceOrderPaymentStatus>,
     *   invoiceNumber: string,
     *   billTo: string,
     *   shipTo: string,
     *   createdBy: string,
     *   updatedBy: string,
     *   updatedAt: DateTime,
     *   paypointId?: ?int,
     *   paypointName?: ?string,
     *   entryName?: ?string,
     *   paidAt?: ?DateTime,
     *   trackingCarrier?: ?string,
     *   trackingNumber?: ?string,
     *   expectedShipAt?: ?DateTime,
     *   dispatchedAt?: ?DateTime,
     *   deliveredAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->orderNumber = $values['orderNumber'];
        $this->status = $values['status'];
        $this->orderDate = $values['orderDate'];
        $this->organizationId = $values['organizationId'];
        $this->organizationName = $values['organizationName'];
        $this->paypointId = $values['paypointId'] ?? null;
        $this->paypointName = $values['paypointName'] ?? null;
        $this->entryName = $values['entryName'] ?? null;
        $this->units = $values['units'];
        $this->deviceSummary = $values['deviceSummary'];
        $this->deviceSubtotal = $values['deviceSubtotal'];
        $this->shippingTotal = $values['shippingTotal'];
        $this->total = $values['total'];
        $this->currency = $values['currency'];
        $this->paymentOption = $values['paymentOption'];
        $this->paymentStatus = $values['paymentStatus'];
        $this->paidAt = $values['paidAt'] ?? null;
        $this->invoiceNumber = $values['invoiceNumber'];
        $this->billTo = $values['billTo'];
        $this->shipTo = $values['shipTo'];
        $this->trackingCarrier = $values['trackingCarrier'] ?? null;
        $this->trackingNumber = $values['trackingNumber'] ?? null;
        $this->expectedShipAt = $values['expectedShipAt'] ?? null;
        $this->dispatchedAt = $values['dispatchedAt'] ?? null;
        $this->deliveredAt = $values['deliveredAt'] ?? null;
        $this->createdBy = $values['createdBy'];
        $this->updatedBy = $values['updatedBy'];
        $this->updatedAt = $values['updatedAt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
