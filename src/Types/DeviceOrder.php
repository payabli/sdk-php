<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use DateTime;
use Payabli\Core\Types\Date;
use Payabli\Core\Types\ArrayType;

/**
 * A device order.
 */
class DeviceOrder extends JsonSerializableType
{
    /**
     * @var int $id The order's internal ID.
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * The order number. Use it in the path of the other device order
     * endpoints.
     *
     * @var string $orderNumber
     */
    #[JsonProperty('orderNumber')]
    public string $orderNumber;

    /**
     * @var value-of<DeviceOrderStatus> $status
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var DateTime $createdAt When the order was placed, in UTC.
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @var string $createdBy Who placed the order.
     */
    #[JsonProperty('createdBy')]
    public string $createdBy;

    /**
     * @var DateTime $updatedAt When the order was last updated, in UTC.
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $updatedAt;

    /**
     * @var string $updatedBy Who last updated the order.
     */
    #[JsonProperty('updatedBy')]
    public string $updatedBy;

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
     * @var string $currency The currency of the order's amounts, for example `USD`.
     */
    #[JsonProperty('currency')]
    public string $currency;

    /**
     * @var DeviceOrderAddressDetail $billTo The billing address for the order.
     */
    #[JsonProperty('billTo')]
    public DeviceOrderAddressDetail $billTo;

    /**
     * @var DeviceOrderAddressDetail $shipTo The address the devices ship to.
     */
    #[JsonProperty('shipTo')]
    public DeviceOrderAddressDetail $shipTo;

    /**
     * @var ?string $contactName The name of the contact person for the order.
     */
    #[JsonProperty('contactName')]
    public ?string $contactName;

    /**
     * @var string $contactEmail The contact email for the order.
     */
    #[JsonProperty('contactEmail')]
    public string $contactEmail;

    /**
     * @var ?string $contactPhone The contact phone number for the order.
     */
    #[JsonProperty('contactPhone')]
    public ?string $contactPhone;

    /**
     * @var DeviceOrderPayment $payment
     */
    #[JsonProperty('payment')]
    public DeviceOrderPayment $payment;

    /**
     * @var DeviceOrderShipment $shipment
     */
    #[JsonProperty('shipment')]
    public DeviceOrderShipment $shipment;

    /**
     * @var array<DeviceOrderLineDetail> $lines The devices on the order.
     */
    #[JsonProperty('lines'), ArrayType([DeviceOrderLineDetail::class])]
    public array $lines;

    /**
     * @var array<DeviceOrderHistoryEvent> $history The order's events, oldest first.
     */
    #[JsonProperty('history'), ArrayType([DeviceOrderHistoryEvent::class])]
    public array $history;

    /**
     * The statuses you can move the order to from its current status. Use it
     * to decide what to show your users, instead of building the order
     * lifecycle into your code.
     *
     * @var array<value-of<DeviceOrderStatus>> $allowedNextStates
     */
    #[JsonProperty('allowedNextStates'), ArrayType(['string'])]
    public array $allowedNextStates;

    /**
     * @var DateTime $termsAcceptedAt When the person placing the order accepted the terms, in UTC.
     */
    #[JsonProperty('termsAcceptedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $termsAcceptedAt;

    /**
     * @param array{
     *   id: int,
     *   orderNumber: string,
     *   status: value-of<DeviceOrderStatus>,
     *   createdAt: DateTime,
     *   createdBy: string,
     *   updatedAt: DateTime,
     *   updatedBy: string,
     *   organizationId: int,
     *   organizationName: string,
     *   deviceSubtotal: float,
     *   shippingTotal: float,
     *   total: float,
     *   currency: string,
     *   billTo: DeviceOrderAddressDetail,
     *   shipTo: DeviceOrderAddressDetail,
     *   contactEmail: string,
     *   payment: DeviceOrderPayment,
     *   shipment: DeviceOrderShipment,
     *   lines: array<DeviceOrderLineDetail>,
     *   history: array<DeviceOrderHistoryEvent>,
     *   allowedNextStates: array<value-of<DeviceOrderStatus>>,
     *   termsAcceptedAt: DateTime,
     *   paypointId?: ?int,
     *   paypointName?: ?string,
     *   entryName?: ?string,
     *   contactName?: ?string,
     *   contactPhone?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->orderNumber = $values['orderNumber'];
        $this->status = $values['status'];
        $this->createdAt = $values['createdAt'];
        $this->createdBy = $values['createdBy'];
        $this->updatedAt = $values['updatedAt'];
        $this->updatedBy = $values['updatedBy'];
        $this->organizationId = $values['organizationId'];
        $this->organizationName = $values['organizationName'];
        $this->paypointId = $values['paypointId'] ?? null;
        $this->paypointName = $values['paypointName'] ?? null;
        $this->entryName = $values['entryName'] ?? null;
        $this->deviceSubtotal = $values['deviceSubtotal'];
        $this->shippingTotal = $values['shippingTotal'];
        $this->total = $values['total'];
        $this->currency = $values['currency'];
        $this->billTo = $values['billTo'];
        $this->shipTo = $values['shipTo'];
        $this->contactName = $values['contactName'] ?? null;
        $this->contactEmail = $values['contactEmail'];
        $this->contactPhone = $values['contactPhone'] ?? null;
        $this->payment = $values['payment'];
        $this->shipment = $values['shipment'];
        $this->lines = $values['lines'];
        $this->history = $values['history'];
        $this->allowedNextStates = $values['allowedNextStates'];
        $this->termsAcceptedAt = $values['termsAcceptedAt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
