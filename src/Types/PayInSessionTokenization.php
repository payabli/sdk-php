<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * How to save the payment method. Required for `tokenize`, and not allowed
 * for other operations.
 */
class PayInSessionTokenization extends JsonSerializableType
{
    /**
     * How long the saved payment method is valid.
     *
     * - `temporary`: valid for 12 hours.
     * - `permanent`: doesn't expire.
     *
     * @var value-of<PayInSessionTokenizationLifetime> $lifetime
     */
    #[JsonProperty('lifetime')]
    public string $lifetime;

    /**
     * Whether the saved payment method belongs to a customer.
     *
     * - `customer`: links the payment method to the customer in
     *   `customerData`, which is required.
     * - `anonymous`: saves the payment method without a customer.
     *   `customerData` isn't allowed.
     *
     * Apple Pay and Google Pay require `customer`.
     *
     * @var value-of<PayInSessionTokenizationCustomerMode> $customerMode
     */
    #[JsonProperty('customerMode')]
    public string $customerMode;

    /**
     * When `true`, creates a customer record from `customerData` if no
     * matching customer exists. Defaults to `false`. Requires
     * `customerMode` to be `customer`.
     *
     * @var ?bool $forceCustomerCreation
     */
    #[JsonProperty('forceCustomerCreation')]
    public ?bool $forceCustomerCreation;

    /**
     * When `true`, validates the bank account when it's saved. Defaults to
     * `false`. Requires `methods` to include `ach`.
     *
     * @var ?bool $achValidation
     */
    #[JsonProperty('achValidation')]
    public ?bool $achValidation;

    /**
     * @var ?string $methodDescription A description of the saved payment method, 1 to 255 characters.
     */
    #[JsonProperty('methodDescription')]
    public ?string $methodDescription;

    /**
     * The token type to create. If you leave it out, Payabli uses the
     * default for the paypoint.
     *
     * - `0`: single use
     * - `1`: universal
     * - `2`: network token
     *
     * @var ?int $methodType
     */
    #[JsonProperty('methodType')]
    public ?int $methodType;

    /**
     * @param array{
     *   lifetime: value-of<PayInSessionTokenizationLifetime>,
     *   customerMode: value-of<PayInSessionTokenizationCustomerMode>,
     *   forceCustomerCreation?: ?bool,
     *   achValidation?: ?bool,
     *   methodDescription?: ?string,
     *   methodType?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->lifetime = $values['lifetime'];
        $this->customerMode = $values['customerMode'];
        $this->forceCustomerCreation = $values['forceCustomerCreation'] ?? null;
        $this->achValidation = $values['achValidation'] ?? null;
        $this->methodDescription = $values['methodDescription'] ?? null;
        $this->methodType = $values['methodType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
