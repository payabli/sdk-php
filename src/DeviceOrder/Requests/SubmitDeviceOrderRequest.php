<?php

namespace Payabli\DeviceOrder\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Types\DeviceOrderLine;
use Payabli\Core\Types\ArrayType;
use Payabli\Types\DeviceOrderAddress;
use Payabli\Types\DeviceOrderPaymentOption;

class SubmitDeviceOrderRequest extends JsonSerializableType
{
    /**
     * A unique ID that you generate for each order, 1 to 100 characters
     * long. If you send a request again with the same key, Payabli
     * returns the original order instead of creating a duplicate.
     *
     * @var string $idempotencyKey
     */
    public string $idempotencyKey;

    /**
     * The ID of the organization the devices are for. Required for an
     * organization-level order. When you send `entryName`, you can omit it,
     * and Payabli uses the paypoint's parent organization.
     *
     * @var ?int $organizationId
     */
    #[JsonProperty('organizationId')]
    public ?int $organizationId;

    /**
     * The entry name of the paypoint the devices are for. Omit it for an
     * organization-level order. Payabli matches the entry name without regard
     * to letter case or leading and trailing spaces. The request returns `400`
     * with the message `Recipient not found.` when the entry name doesn't
     * exist or belongs to someone else, matches more than one paypoint, isn't
     * in the organization you sent in `organizationId`, or is longer than 255
     * characters.
     *
     * @var ?string $entryName
     */
    #[JsonProperty('entryName')]
    public ?string $entryName;

    /**
     * The devices and quantities to order. Each device can appear only once,
     * so use `quantity` to order more than one unit. An order can include up
     * to 100 units in total.
     *
     * @var array<DeviceOrderLine> $lines
     */
    #[JsonProperty('lines'), ArrayType([DeviceOrderLine::class])]
    public array $lines;

    /**
     * @var DeviceOrderAddress $billTo The billing address for the order.
     */
    #[JsonProperty('billTo')]
    public DeviceOrderAddress $billTo;

    /**
     * @var DeviceOrderAddress $shipTo The address to ship the devices to.
     */
    #[JsonProperty('shipTo')]
    public DeviceOrderAddress $shipTo;

    /**
     * @var ?string $contactName The name of the contact person for the order.
     */
    #[JsonProperty('contactName')]
    public ?string $contactName;

    /**
     * The contact email for the order. Payabli sends the order
     * confirmation and the payment receipt to this address.
     *
     * @var string $contactEmail
     */
    #[JsonProperty('contactEmail')]
    public string $contactEmail;

    /**
     * The contact phone number for the order. When you send a value, it
     * must contain 7 to 15 digits, optionally starting with `+`. Spaces,
     * parentheses, periods, and hyphens are ignored.
     *
     * @var ?string $contactPhone
     */
    #[JsonProperty('contactPhone')]
    public ?string $contactPhone;

    /**
     * @var ?value-of<DeviceOrderPaymentOption> $paymentOption
     */
    #[JsonProperty('paymentOption')]
    public ?string $paymentOption;

    /**
     * Confirms that the person placing the order accepted the terms at the
     * catalog's `termsUrl`. Must be `true`. Show the terms to that person and
     * send `true` only after they accept. Payabli records who placed the
     * order and when.
     *
     * @var bool $termsAccepted
     */
    #[JsonProperty('termsAccepted')]
    public bool $termsAccepted;

    /**
     * Set to `true` when you pay for the order with
     * `POST /DeviceOrder/{orderNumber}/pay` right after you place it. Payabli
     * then sends the order confirmation email after the payment is approved,
     * instead of when you place the order. When it's `false` or omitted,
     * Payabli sends the confirmation email when you place the order.
     *
     * If you set this to `true` and the order is paid some other way,
     * Payabli sends only the payment receipt and no confirmation email.
     *
     * @var ?bool $payInline
     */
    #[JsonProperty('payInline')]
    public ?bool $payInline;

    /**
     * @param array{
     *   idempotencyKey: string,
     *   lines: array<DeviceOrderLine>,
     *   billTo: DeviceOrderAddress,
     *   shipTo: DeviceOrderAddress,
     *   contactEmail: string,
     *   termsAccepted: bool,
     *   organizationId?: ?int,
     *   entryName?: ?string,
     *   contactName?: ?string,
     *   contactPhone?: ?string,
     *   paymentOption?: ?value-of<DeviceOrderPaymentOption>,
     *   payInline?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->idempotencyKey = $values['idempotencyKey'];
        $this->organizationId = $values['organizationId'] ?? null;
        $this->entryName = $values['entryName'] ?? null;
        $this->lines = $values['lines'];
        $this->billTo = $values['billTo'];
        $this->shipTo = $values['shipTo'];
        $this->contactName = $values['contactName'] ?? null;
        $this->contactEmail = $values['contactEmail'];
        $this->contactPhone = $values['contactPhone'] ?? null;
        $this->paymentOption = $values['paymentOption'] ?? null;
        $this->termsAccepted = $values['termsAccepted'];
        $this->payInline = $values['payInline'] ?? null;
    }
}
