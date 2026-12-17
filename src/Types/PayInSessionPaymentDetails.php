<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * The payment amount and details. Required for `pay`, `auth`, and
 * `autopay`. Not allowed for `tokenize`.
 */
class PayInSessionPaymentDetails extends JsonSerializableType
{
    /**
     * @var float $totalAmount The total amount to charge, including any `serviceFee`. Must be greater than 0.
     */
    #[JsonProperty('totalAmount')]
    public float $totalAmount;

    /**
     * @var ?float $serviceFee A service fee already included in `totalAmount`. Must be 0 or more, and less than `totalAmount`.
     */
    #[JsonProperty('serviceFee')]
    public ?float $serviceFee;

    /**
     * @var ?value-of<PayInSessionPaymentDetailsCurrency> $currency The currency code. If you leave it out, the component displays USD.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $checkNumber The check number. When the customer pays by check, the number captured from the check replaces this value.
     */
    #[JsonProperty('checkNumber')]
    public ?string $checkNumber;

    /**
     * @var ?string $checkUniqueId A unique identifier for the check. When the customer pays by check, the value captured from the check replaces this value.
     */
    #[JsonProperty('checkUniqueId')]
    public ?string $checkUniqueId;

    /**
     * @var ?string $orderDescription A description of the order.
     */
    #[JsonProperty('orderDescription')]
    public ?string $orderDescription;

    /**
     * @var ?string $orderId Your identifier for the order.
     */
    #[JsonProperty('orderId')]
    public ?string $orderId;

    /**
     * @var ?string $orderIdAlternative An alternative identifier for the order.
     */
    #[JsonProperty('orderIdAlternative')]
    public ?string $orderIdAlternative;

    /**
     * @var ?string $paymentDescription A description of the payment.
     */
    #[JsonProperty('paymentDescription')]
    public ?string $paymentDescription;

    /**
     * @var ?string $settlementDescriptor The descriptor that appears on the customer's statement.
     */
    #[JsonProperty('settlementDescriptor')]
    public ?string $settlementDescriptor;

    /**
     * @var ?string $groupNumber A group number to associate with the transaction.
     */
    #[JsonProperty('groupNumber')]
    public ?string $groupNumber;

    /**
     * @var ?bool $unbundled Whether the transaction is unbundled.
     */
    #[JsonProperty('unbundled')]
    public ?bool $unbundled;

    /**
     * @var ?array<PayInSessionPaymentCategory> $categories Line-item categories for the payment. Up to 50.
     */
    #[JsonProperty('categories'), ArrayType([PayInSessionPaymentCategory::class])]
    public ?array $categories;

    /**
     * @var ?array<PayInSessionSplitFunding> $splitFunding How to split the payment's funds between accounts. Up to 50 allocations.
     */
    #[JsonProperty('splitFunding'), ArrayType([PayInSessionSplitFunding::class])]
    public ?array $splitFunding;

    /**
     * @param array{
     *   totalAmount: float,
     *   serviceFee?: ?float,
     *   currency?: ?value-of<PayInSessionPaymentDetailsCurrency>,
     *   checkNumber?: ?string,
     *   checkUniqueId?: ?string,
     *   orderDescription?: ?string,
     *   orderId?: ?string,
     *   orderIdAlternative?: ?string,
     *   paymentDescription?: ?string,
     *   settlementDescriptor?: ?string,
     *   groupNumber?: ?string,
     *   unbundled?: ?bool,
     *   categories?: ?array<PayInSessionPaymentCategory>,
     *   splitFunding?: ?array<PayInSessionSplitFunding>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->totalAmount = $values['totalAmount'];
        $this->serviceFee = $values['serviceFee'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->checkNumber = $values['checkNumber'] ?? null;
        $this->checkUniqueId = $values['checkUniqueId'] ?? null;
        $this->orderDescription = $values['orderDescription'] ?? null;
        $this->orderId = $values['orderId'] ?? null;
        $this->orderIdAlternative = $values['orderIdAlternative'] ?? null;
        $this->paymentDescription = $values['paymentDescription'] ?? null;
        $this->settlementDescriptor = $values['settlementDescriptor'] ?? null;
        $this->groupNumber = $values['groupNumber'] ?? null;
        $this->unbundled = $values['unbundled'] ?? null;
        $this->categories = $values['categories'] ?? null;
        $this->splitFunding = $values['splitFunding'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
