<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

class CapturePaymentDetails extends JsonSerializableType
{
    /**
     * Total amount to capture, including the `serviceFee` amount. The amount
     * must be greater than zero and can't be greater than the authorized
     * amount. The net amount (`totalAmount` minus `serviceFee`) must also be
     * greater than zero.
     *
     * @var float $totalAmount
     */
    #[JsonProperty('totalAmount')]
    public float $totalAmount;

    /**
     * @var ?float $serviceFee Service fee to capture for the transaction.
     */
    #[JsonProperty('serviceFee')]
    public ?float $serviceFee;

    /**
     * @param array{
     *   totalAmount: float,
     *   serviceFee?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->totalAmount = $values['totalAmount'];
        $this->serviceFee = $values['serviceFee'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
