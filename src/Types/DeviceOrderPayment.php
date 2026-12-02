<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use DateTime;
use Payabli\Core\Types\Date;

/**
 * The order's payment details.
 */
class DeviceOrderPayment extends JsonSerializableType
{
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
     * @var int $invoiceId The ID of the invoice Payabli created for the order.
     */
    #[JsonProperty('invoiceId')]
    public int $invoiceId;

    /**
     * @var string $invoiceNumber The number of the invoice Payabli created for the order.
     */
    #[JsonProperty('invoiceNumber')]
    public string $invoiceNumber;

    /**
     * @var ?DateTime $paidAt When the order was paid, in UTC. `null` until it's paid.
     */
    #[JsonProperty('paidAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $paidAt;

    /**
     * @var ?string $method The payment method used. `null` until the order is paid.
     */
    #[JsonProperty('method')]
    public ?string $method;

    /**
     * @var ?string $lastFour The last four digits of the card used. `null` until the order is paid.
     */
    #[JsonProperty('lastFour')]
    public ?string $lastFour;

    /**
     * @var ?string $transactionId The ID of the payment transaction. `null` until the order is paid.
     */
    #[JsonProperty('transactionId')]
    public ?string $transactionId;

    /**
     * @param array{
     *   paymentOption: value-of<DeviceOrderPaymentOption>,
     *   paymentStatus: value-of<DeviceOrderPaymentStatus>,
     *   invoiceId: int,
     *   invoiceNumber: string,
     *   paidAt?: ?DateTime,
     *   method?: ?string,
     *   lastFour?: ?string,
     *   transactionId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->paymentOption = $values['paymentOption'];
        $this->paymentStatus = $values['paymentStatus'];
        $this->invoiceId = $values['invoiceId'];
        $this->invoiceNumber = $values['invoiceNumber'];
        $this->paidAt = $values['paidAt'] ?? null;
        $this->method = $values['method'] ?? null;
        $this->lastFour = $values['lastFour'] ?? null;
        $this->transactionId = $values['transactionId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
