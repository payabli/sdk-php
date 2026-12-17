<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * A line-item category for the payment.
 */
class PayInSessionPaymentCategory extends JsonSerializableType
{
    /**
     * @var ?string $label The category name.
     */
    #[JsonProperty('label')]
    public ?string $label;

    /**
     * @var ?string $description A description of the category.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?float $amount The category amount. Must be greater than 0.
     */
    #[JsonProperty('amount')]
    public ?float $amount;

    /**
     * @var ?int $qty The quantity for the category.
     */
    #[JsonProperty('qty')]
    public ?int $qty;

    /**
     * @param array{
     *   label?: ?string,
     *   description?: ?string,
     *   amount?: ?float,
     *   qty?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->label = $values['label'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->amount = $values['amount'] ?? null;
        $this->qty = $values['qty'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
