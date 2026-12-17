<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * An invoice to associate with the payment. Applies to `pay`, `auth`, and
 * `autopay`. Not allowed for `tokenize`. Every field is optional, and an
 * empty object is allowed.
 */
class PayInSessionInvoiceData extends JsonSerializableType
{
    /**
     * @var ?string $invoiceNumber The invoice number.
     */
    #[JsonProperty('invoiceNumber')]
    public ?string $invoiceNumber;

    /**
     * @var ?string $invoiceDate The invoice date.
     */
    #[JsonProperty('invoiceDate')]
    public ?string $invoiceDate;

    /**
     * @var ?string $invoiceDueDate The date the invoice is due.
     */
    #[JsonProperty('invoiceDueDate')]
    public ?string $invoiceDueDate;

    /**
     * @var ?string $invoiceEndDate The end date for a recurring invoice.
     */
    #[JsonProperty('invoiceEndDate')]
    public ?string $invoiceEndDate;

    /**
     * @var ?int $invoiceStatus The invoice status.
     */
    #[JsonProperty('invoiceStatus')]
    public ?int $invoiceStatus;

    /**
     * @var ?int $invoiceType The invoice type.
     */
    #[JsonProperty('invoiceType')]
    public ?int $invoiceType;

    /**
     * @var ?string $frequency How often a recurring invoice is billed.
     */
    #[JsonProperty('frequency')]
    public ?string $frequency;

    /**
     * @var ?string $paymentTerms The invoice's payment terms.
     */
    #[JsonProperty('paymentTerms')]
    public ?string $paymentTerms;

    /**
     * @var ?string $termsConditions The invoice's terms and conditions.
     */
    #[JsonProperty('termsConditions')]
    public ?string $termsConditions;

    /**
     * @var ?string $notes Notes on the invoice.
     */
    #[JsonProperty('notes')]
    public ?string $notes;

    /**
     * @var ?float $tax The tax amount.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?float $discount The discount amount.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?float $invoiceAmount The invoice total.
     */
    #[JsonProperty('invoiceAmount')]
    public ?float $invoiceAmount;

    /**
     * @var ?float $freightAmount The freight amount.
     */
    #[JsonProperty('freightAmount')]
    public ?float $freightAmount;

    /**
     * @var ?float $dutyAmount The duty amount.
     */
    #[JsonProperty('dutyAmount')]
    public ?float $dutyAmount;

    /**
     * @var ?string $purchaseOrder The purchase order number.
     */
    #[JsonProperty('purchaseOrder')]
    public ?string $purchaseOrder;

    /**
     * @var ?string $firstName The first name on the invoice.
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $lastName The last name on the invoice.
     */
    #[JsonProperty('lastName')]
    public ?string $lastName;

    /**
     * @var ?string $company The company name on the invoice.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $shippingAddress1 The first line of the shipping address.
     */
    #[JsonProperty('shippingAddress1')]
    public ?string $shippingAddress1;

    /**
     * @var ?string $shippingAddress2 The second line of the shipping address.
     */
    #[JsonProperty('shippingAddress2')]
    public ?string $shippingAddress2;

    /**
     * @var ?string $shippingCity The shipping city.
     */
    #[JsonProperty('shippingCity')]
    public ?string $shippingCity;

    /**
     * @var ?string $shippingState The shipping state or province.
     */
    #[JsonProperty('shippingState')]
    public ?string $shippingState;

    /**
     * @var ?string $shippingZip The shipping ZIP or postal code.
     */
    #[JsonProperty('shippingZip')]
    public ?string $shippingZip;

    /**
     * @var ?string $shippingCountry The shipping country.
     */
    #[JsonProperty('shippingCountry')]
    public ?string $shippingCountry;

    /**
     * @var ?string $shippingEmail The shipping contact's email address.
     */
    #[JsonProperty('shippingEmail')]
    public ?string $shippingEmail;

    /**
     * @var ?string $shippingPhone The shipping contact's phone number.
     */
    #[JsonProperty('shippingPhone')]
    public ?string $shippingPhone;

    /**
     * @var ?string $shippingFromZip The ZIP or postal code the order ships from.
     */
    #[JsonProperty('shippingFromZip')]
    public ?string $shippingFromZip;

    /**
     * @var ?string $summaryCommodityCode The commodity code for the invoice.
     */
    #[JsonProperty('summaryCommodityCode')]
    public ?string $summaryCommodityCode;

    /**
     * @var ?array<PayInSessionInvoiceItem> $items The invoice's line items. Up to 200.
     */
    #[JsonProperty('items'), ArrayType([PayInSessionInvoiceItem::class])]
    public ?array $items;

    /**
     * @var ?array<PayInSessionInvoiceAttachment> $attachments Files attached to the invoice. Up to 10.
     */
    #[JsonProperty('attachments'), ArrayType([PayInSessionInvoiceAttachment::class])]
    public ?array $attachments;

    /**
     * @var ?array<string, string> $additionalData Custom key-value data to store with the invoice. Up to 100 entries.
     */
    #[JsonProperty('additionalData'), ArrayType(['string' => 'string'])]
    public ?array $additionalData;

    /**
     * @param array{
     *   invoiceNumber?: ?string,
     *   invoiceDate?: ?string,
     *   invoiceDueDate?: ?string,
     *   invoiceEndDate?: ?string,
     *   invoiceStatus?: ?int,
     *   invoiceType?: ?int,
     *   frequency?: ?string,
     *   paymentTerms?: ?string,
     *   termsConditions?: ?string,
     *   notes?: ?string,
     *   tax?: ?float,
     *   discount?: ?float,
     *   invoiceAmount?: ?float,
     *   freightAmount?: ?float,
     *   dutyAmount?: ?float,
     *   purchaseOrder?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   company?: ?string,
     *   shippingAddress1?: ?string,
     *   shippingAddress2?: ?string,
     *   shippingCity?: ?string,
     *   shippingState?: ?string,
     *   shippingZip?: ?string,
     *   shippingCountry?: ?string,
     *   shippingEmail?: ?string,
     *   shippingPhone?: ?string,
     *   shippingFromZip?: ?string,
     *   summaryCommodityCode?: ?string,
     *   items?: ?array<PayInSessionInvoiceItem>,
     *   attachments?: ?array<PayInSessionInvoiceAttachment>,
     *   additionalData?: ?array<string, string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->invoiceNumber = $values['invoiceNumber'] ?? null;
        $this->invoiceDate = $values['invoiceDate'] ?? null;
        $this->invoiceDueDate = $values['invoiceDueDate'] ?? null;
        $this->invoiceEndDate = $values['invoiceEndDate'] ?? null;
        $this->invoiceStatus = $values['invoiceStatus'] ?? null;
        $this->invoiceType = $values['invoiceType'] ?? null;
        $this->frequency = $values['frequency'] ?? null;
        $this->paymentTerms = $values['paymentTerms'] ?? null;
        $this->termsConditions = $values['termsConditions'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->tax = $values['tax'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->invoiceAmount = $values['invoiceAmount'] ?? null;
        $this->freightAmount = $values['freightAmount'] ?? null;
        $this->dutyAmount = $values['dutyAmount'] ?? null;
        $this->purchaseOrder = $values['purchaseOrder'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->company = $values['company'] ?? null;
        $this->shippingAddress1 = $values['shippingAddress1'] ?? null;
        $this->shippingAddress2 = $values['shippingAddress2'] ?? null;
        $this->shippingCity = $values['shippingCity'] ?? null;
        $this->shippingState = $values['shippingState'] ?? null;
        $this->shippingZip = $values['shippingZip'] ?? null;
        $this->shippingCountry = $values['shippingCountry'] ?? null;
        $this->shippingEmail = $values['shippingEmail'] ?? null;
        $this->shippingPhone = $values['shippingPhone'] ?? null;
        $this->shippingFromZip = $values['shippingFromZip'] ?? null;
        $this->summaryCommodityCode = $values['summaryCommodityCode'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->attachments = $values['attachments'] ?? null;
        $this->additionalData = $values['additionalData'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
