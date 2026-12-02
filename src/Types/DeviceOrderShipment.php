<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use DateTime;
use Payabli\Core\Types\Date;
use Payabli\Core\Types\ArrayType;

/**
 * The order's shipping and tracking details.
 */
class DeviceOrderShipment extends JsonSerializableType
{
    /**
     * @var ?string $trackingCarrier The shipping carrier. `null` until Payabli ships the order.
     */
    #[JsonProperty('trackingCarrier')]
    public ?string $trackingCarrier;

    /**
     * @var ?string $trackingNumber The carrier's tracking number. `null` until Payabli ships the order.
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
     * @var ?DateTime $canceledAt When the order was canceled, in UTC.
     */
    #[JsonProperty('canceledAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $canceledAt;

    /**
     * @var ?string $cancelReason The reason sent when the order was canceled.
     */
    #[JsonProperty('cancelReason')]
    public ?string $cancelReason;

    /**
     * @var ?string $trackingUrl A link to the carrier's tracking page. `null` until Payabli ships the order.
     */
    #[JsonProperty('trackingUrl')]
    public ?string $trackingUrl;

    /**
     * @var array<DeviceOrderTrackingEvent> $events The carrier's tracking scans. Empty before the carrier's first scan.
     */
    #[JsonProperty('events'), ArrayType([DeviceOrderTrackingEvent::class])]
    public array $events;

    /**
     * @param array{
     *   events: array<DeviceOrderTrackingEvent>,
     *   trackingCarrier?: ?string,
     *   trackingNumber?: ?string,
     *   expectedShipAt?: ?DateTime,
     *   dispatchedAt?: ?DateTime,
     *   deliveredAt?: ?DateTime,
     *   canceledAt?: ?DateTime,
     *   cancelReason?: ?string,
     *   trackingUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->trackingCarrier = $values['trackingCarrier'] ?? null;
        $this->trackingNumber = $values['trackingNumber'] ?? null;
        $this->expectedShipAt = $values['expectedShipAt'] ?? null;
        $this->dispatchedAt = $values['dispatchedAt'] ?? null;
        $this->deliveredAt = $values['deliveredAt'] ?? null;
        $this->canceledAt = $values['canceledAt'] ?? null;
        $this->cancelReason = $values['cancelReason'] ?? null;
        $this->trackingUrl = $values['trackingUrl'] ?? null;
        $this->events = $values['events'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
