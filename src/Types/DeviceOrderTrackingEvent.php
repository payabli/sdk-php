<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use DateTime;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\Date;

/**
 * One carrier tracking scan.
 */
class DeviceOrderTrackingEvent extends JsonSerializableType
{
    /**
     * @var ?DateTime $eventDate When the carrier recorded the scan, in UTC.
     */
    #[JsonProperty('eventDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $eventDate;

    /**
     * @var ?string $location Where the scan happened, as the carrier reports it.
     */
    #[JsonProperty('location')]
    public ?string $location;

    /**
     * @var ?string $description What happened, as the carrier reports it.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @param array{
     *   eventDate?: ?DateTime,
     *   location?: ?string,
     *   description?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->eventDate = $values['eventDate'] ?? null;
        $this->location = $values['location'] ?? null;
        $this->description = $values['description'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
