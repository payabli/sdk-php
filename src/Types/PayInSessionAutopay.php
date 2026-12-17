<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use DateTime;
use Payabli\Core\Types\Date;

/**
 * The recurring payment schedule. Required for `autopay`, and not allowed
 * for other operations.
 */
class PayInSessionAutopay extends JsonSerializableType
{
    /**
     * @var value-of<PayInSessionAutopayFrequency> $frequency How often the recurring payment runs.
     */
    #[JsonProperty('frequency')]
    public string $frequency;

    /**
     * @var DateTime $startDate The date of the first payment, in `YYYY-MM-DD` format. Must be tomorrow or later, in UTC.
     */
    #[JsonProperty('startDate'), Date(Date::TYPE_DATE)]
    public DateTime $startDate;

    /**
     * The date of the last payment, in `YYYY-MM-DD` format. Must be after
     * `startDate`. Required unless `untilCancel` is `true`, and not allowed
     * when it is.
     *
     * @var ?DateTime $endDate
     */
    #[JsonProperty('endDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $endDate;

    /**
     * @var ?bool $untilCancel When `true`, the recurring payment runs until it's canceled. Defaults to `false`.
     */
    #[JsonProperty('untilCancel')]
    public ?bool $untilCancel;

    /**
     * @param array{
     *   frequency: value-of<PayInSessionAutopayFrequency>,
     *   startDate: DateTime,
     *   endDate?: ?DateTime,
     *   untilCancel?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->frequency = $values['frequency'];
        $this->startDate = $values['startDate'];
        $this->endDate = $values['endDate'] ?? null;
        $this->untilCancel = $values['untilCancel'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
