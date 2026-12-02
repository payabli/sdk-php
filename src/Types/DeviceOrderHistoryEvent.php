<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use DateTime;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\Date;

/**
 * One event in the order's history.
 */
class DeviceOrderHistoryEvent extends JsonSerializableType
{
    /**
     * @var DateTime $at When the event happened, in UTC.
     */
    #[JsonProperty('at'), Date(Date::TYPE_DATETIME)]
    public DateTime $at;

    /**
     * @var string $event The event name, for example `DeviceOrderPlaced` or `DeviceOrderCanceled`.
     */
    #[JsonProperty('event')]
    public string $event;

    /**
     * @var ?value-of<DeviceOrderStatus> $fromStatus The status before the event. `null` for the event that placed the order.
     */
    #[JsonProperty('fromStatus')]
    public ?string $fromStatus;

    /**
     * @var value-of<DeviceOrderStatus> $toStatus The status after the event.
     */
    #[JsonProperty('toStatus')]
    public string $toStatus;

    /**
     * @var string $actingUser Who caused the event.
     */
    #[JsonProperty('actingUser')]
    public string $actingUser;

    /**
     * @var ?string $note A note about the event.
     */
    #[JsonProperty('note')]
    public ?string $note;

    /**
     * @param array{
     *   at: DateTime,
     *   event: string,
     *   toStatus: value-of<DeviceOrderStatus>,
     *   actingUser: string,
     *   fromStatus?: ?value-of<DeviceOrderStatus>,
     *   note?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->at = $values['at'];
        $this->event = $values['event'];
        $this->fromStatus = $values['fromStatus'] ?? null;
        $this->toStatus = $values['toStatus'];
        $this->actingUser = $values['actingUser'];
        $this->note = $values['note'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
