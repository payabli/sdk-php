<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * The customer the payment is for. The component doesn't accept customer
 * details from the browser, so pass them here. Required for `pay`, `auth`,
 * `autopay`, and `tokenize` with `customerMode` set to `customer`. Not
 * allowed for `tokenize` with `customerMode` set to `anonymous`. Every
 * field is optional, and an empty object is allowed when you create the
 * session. Include the fields that your paypoint uses to identify
 * customers, such as `customerNumber`. If one is missing, the payment
 * fails when the customer submits it.
 */
class PayInSessionCustomerData extends JsonSerializableType
{
    /**
     * @var ?int $customerId The Payabli identifier of an existing customer.
     */
    #[JsonProperty('customerId')]
    public ?int $customerId;

    /**
     * @var ?int $customerStatus The customer's status.
     */
    #[JsonProperty('customerStatus')]
    public ?int $customerStatus;

    /**
     * @var ?string $firstName The customer's first name.
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $lastName The customer's last name.
     */
    #[JsonProperty('lastName')]
    public ?string $lastName;

    /**
     * @var ?string $company The customer's company name.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $customerNumber Your identifier for the customer.
     */
    #[JsonProperty('customerNumber')]
    public ?string $customerNumber;

    /**
     * @var ?string $billingAddress1 The first line of the customer's billing address.
     */
    #[JsonProperty('billingAddress1')]
    public ?string $billingAddress1;

    /**
     * @var ?string $billingAddress2 The second line of the customer's billing address.
     */
    #[JsonProperty('billingAddress2')]
    public ?string $billingAddress2;

    /**
     * @var ?string $billingCity The customer's billing city.
     */
    #[JsonProperty('billingCity')]
    public ?string $billingCity;

    /**
     * @var ?string $billingState The customer's billing state or province.
     */
    #[JsonProperty('billingState')]
    public ?string $billingState;

    /**
     * @var ?string $billingZip The customer's billing ZIP or postal code.
     */
    #[JsonProperty('billingZip')]
    public ?string $billingZip;

    /**
     * @var ?string $billingCountry The customer's billing country.
     */
    #[JsonProperty('billingCountry')]
    public ?string $billingCountry;

    /**
     * @var ?string $billingPhone The customer's phone number.
     */
    #[JsonProperty('billingPhone')]
    public ?string $billingPhone;

    /**
     * @var ?string $billingEmail The customer's email address.
     */
    #[JsonProperty('billingEmail')]
    public ?string $billingEmail;

    /**
     * @var ?string $shippingAddress1 The first line of the customer's shipping address.
     */
    #[JsonProperty('shippingAddress1')]
    public ?string $shippingAddress1;

    /**
     * @var ?string $shippingAddress2 The second line of the customer's shipping address.
     */
    #[JsonProperty('shippingAddress2')]
    public ?string $shippingAddress2;

    /**
     * @var ?string $shippingCity The customer's shipping city.
     */
    #[JsonProperty('shippingCity')]
    public ?string $shippingCity;

    /**
     * @var ?string $shippingState The customer's shipping state or province.
     */
    #[JsonProperty('shippingState')]
    public ?string $shippingState;

    /**
     * @var ?string $shippingZip The customer's shipping ZIP or postal code.
     */
    #[JsonProperty('shippingZip')]
    public ?string $shippingZip;

    /**
     * @var ?string $shippingCountry The customer's shipping country.
     */
    #[JsonProperty('shippingCountry')]
    public ?string $shippingCountry;

    /**
     * @var ?array<string, string> $additionalData Custom key-value data to store with the customer. Up to 100 entries.
     */
    #[JsonProperty('additionalData'), ArrayType(['string' => 'string'])]
    public ?array $additionalData;

    /**
     * @var ?array<string> $identifierFields The `customerData` fields Payabli uses to match an existing customer. Up to 20.
     */
    #[JsonProperty('identifierFields'), ArrayType(['string'])]
    public ?array $identifierFields;

    /**
     * @param array{
     *   customerId?: ?int,
     *   customerStatus?: ?int,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   company?: ?string,
     *   customerNumber?: ?string,
     *   billingAddress1?: ?string,
     *   billingAddress2?: ?string,
     *   billingCity?: ?string,
     *   billingState?: ?string,
     *   billingZip?: ?string,
     *   billingCountry?: ?string,
     *   billingPhone?: ?string,
     *   billingEmail?: ?string,
     *   shippingAddress1?: ?string,
     *   shippingAddress2?: ?string,
     *   shippingCity?: ?string,
     *   shippingState?: ?string,
     *   shippingZip?: ?string,
     *   shippingCountry?: ?string,
     *   additionalData?: ?array<string, string>,
     *   identifierFields?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->customerId = $values['customerId'] ?? null;
        $this->customerStatus = $values['customerStatus'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->company = $values['company'] ?? null;
        $this->customerNumber = $values['customerNumber'] ?? null;
        $this->billingAddress1 = $values['billingAddress1'] ?? null;
        $this->billingAddress2 = $values['billingAddress2'] ?? null;
        $this->billingCity = $values['billingCity'] ?? null;
        $this->billingState = $values['billingState'] ?? null;
        $this->billingZip = $values['billingZip'] ?? null;
        $this->billingCountry = $values['billingCountry'] ?? null;
        $this->billingPhone = $values['billingPhone'] ?? null;
        $this->billingEmail = $values['billingEmail'] ?? null;
        $this->shippingAddress1 = $values['shippingAddress1'] ?? null;
        $this->shippingAddress2 = $values['shippingAddress2'] ?? null;
        $this->shippingCity = $values['shippingCity'] ?? null;
        $this->shippingState = $values['shippingState'] ?? null;
        $this->shippingZip = $values['shippingZip'] ?? null;
        $this->shippingCountry = $values['shippingCountry'] ?? null;
        $this->additionalData = $values['additionalData'] ?? null;
        $this->identifierFields = $values['identifierFields'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
