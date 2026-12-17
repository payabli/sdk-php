<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * Server-side configuration for a Pay In component: what it does, which
 * payment methods it accepts, and what it already knows about the payment
 * and the customer. The component rejects fields that aren't listed here.
 *
 * Which fields apply depends on `operation`:
 *
 * - `pay` and `auth` require `paymentDetails` and `customerData`.
 * - `tokenize` requires `tokenization`, and doesn't allow `paymentDetails`,
 *   `invoiceData`, `forceCustomerCreation`, or `saveIfSuccess`.
 * - `autopay` requires `paymentDetails`, `customerData`, and `autopay`, and
 *   doesn't allow `fields`, `ach`, `defaults.achAccountType`, or
 *   `saveIfSuccess`.
 */
class PayInSessionConfig extends JsonSerializableType
{
    /**
     * The action the component performs with the payment method it
     * collects. Defaults to `pay`.
     *
     * - `pay` runs a sale.
     * - `auth` authorizes a payment without capturing it.
     * - `tokenize` saves the payment method without running a transaction.
     * - `autopay` creates a recurring payment (subscription) with a wallet.
     *
     * @var ?value-of<PayInSessionConfigOperation> $operation
     */
    #[JsonProperty('operation')]
    public ?string $operation;

    /**
     * A key that keeps the component from submitting the same operation
     * twice. Use 1 to 64 letters, digits, hyphens, underscores, periods, or
     * colons. If you leave it out, Payabli generates one for the session.
     *
     * @var ?string $idempotencyKey
     */
    #[JsonProperty('idempotencyKey')]
    public ?string $idempotencyKey;

    /**
     * The payment methods the component offers. If you leave this empty,
     * the component offers every method the paypoint supports for the
     * operation.
     *
     * Each operation supports these methods:
     *
     * - `pay`: `card`, `ach`, `check`, `applepay`, `googlepay`
     * - `auth`: `card`, `applepay`, `googlepay`
     * - `tokenize`: `card`, `ach`, `applepay`, `googlepay`
     * - `autopay`: `applepay`, `googlepay`
     *
     * @var ?array<value-of<PayInSessionConfigMethodsItem>> $methods
     */
    #[JsonProperty('methods'), ArrayType(['string'])]
    public ?array $methods;

    /**
     * @var ?PayInSessionFields $fields
     */
    #[JsonProperty('fields')]
    public ?PayInSessionFields $fields;

    /**
     * @var ?PayInSessionDefaults $defaults
     */
    #[JsonProperty('defaults')]
    public ?PayInSessionDefaults $defaults;

    /**
     * @var ?PayInSessionPaymentDetails $paymentDetails
     */
    #[JsonProperty('paymentDetails')]
    public ?PayInSessionPaymentDetails $paymentDetails;

    /**
     * The card networks the component accepts. If you leave this empty, the
     * component accepts every card network the paypoint supports. Apple Pay
     * and Google Pay use these values to build their payment request.
     *
     * @var ?array<value-of<PayInSessionConfigAcceptedCardBrandsItem>> $acceptedCardBrands
     */
    #[JsonProperty('acceptedCardBrands'), ArrayType(['string'])]
    public ?array $acceptedCardBrands;

    /**
     * @var ?PayInSessionTokenization $tokenization
     */
    #[JsonProperty('tokenization')]
    public ?PayInSessionTokenization $tokenization;

    /**
     * @var ?PayInSessionAch $ach
     */
    #[JsonProperty('ach')]
    public ?PayInSessionAch $ach;

    /**
     * @var ?PayInSessionAutopay $autopay
     */
    #[JsonProperty('autopay')]
    public ?PayInSessionAutopay $autopay;

    /**
     * When `true`, creates a customer record from `customerData` if no
     * matching customer exists. Defaults to `false`. Applies to `pay`,
     * `auth`, and `autopay`. For `tokenize`, use
     * `tokenization.forceCustomerCreation`.
     *
     * @var ?bool $forceCustomerCreation
     */
    #[JsonProperty('forceCustomerCreation')]
    public ?bool $forceCustomerCreation;

    /**
     * @var ?PayInSessionCustomerData $customerData
     */
    #[JsonProperty('customerData')]
    public ?PayInSessionCustomerData $customerData;

    /**
     * @var ?PayInSessionInvoiceData $invoiceData
     */
    #[JsonProperty('invoiceData')]
    public ?PayInSessionInvoiceData $invoiceData;

    /**
     * When `true`, saves the payment method after a successful `pay` or
     * `auth` operation. Defaults to `false`. Not available for `tokenize`
     * or `autopay`, or for checks.
     *
     * @var ?bool $saveIfSuccess
     */
    #[JsonProperty('saveIfSuccess')]
    public ?bool $saveIfSuccess;

    /**
     * @param array{
     *   operation?: ?value-of<PayInSessionConfigOperation>,
     *   idempotencyKey?: ?string,
     *   methods?: ?array<value-of<PayInSessionConfigMethodsItem>>,
     *   fields?: ?PayInSessionFields,
     *   defaults?: ?PayInSessionDefaults,
     *   paymentDetails?: ?PayInSessionPaymentDetails,
     *   acceptedCardBrands?: ?array<value-of<PayInSessionConfigAcceptedCardBrandsItem>>,
     *   tokenization?: ?PayInSessionTokenization,
     *   ach?: ?PayInSessionAch,
     *   autopay?: ?PayInSessionAutopay,
     *   forceCustomerCreation?: ?bool,
     *   customerData?: ?PayInSessionCustomerData,
     *   invoiceData?: ?PayInSessionInvoiceData,
     *   saveIfSuccess?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->operation = $values['operation'] ?? null;
        $this->idempotencyKey = $values['idempotencyKey'] ?? null;
        $this->methods = $values['methods'] ?? null;
        $this->fields = $values['fields'] ?? null;
        $this->defaults = $values['defaults'] ?? null;
        $this->paymentDetails = $values['paymentDetails'] ?? null;
        $this->acceptedCardBrands = $values['acceptedCardBrands'] ?? null;
        $this->tokenization = $values['tokenization'] ?? null;
        $this->ach = $values['ach'] ?? null;
        $this->autopay = $values['autopay'] ?? null;
        $this->forceCustomerCreation = $values['forceCustomerCreation'] ?? null;
        $this->customerData = $values['customerData'] ?? null;
        $this->invoiceData = $values['invoiceData'] ?? null;
        $this->saveIfSuccess = $values['saveIfSuccess'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
