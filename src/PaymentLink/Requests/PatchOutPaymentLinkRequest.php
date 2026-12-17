<?php

namespace Payabli\PaymentLink\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Types\PaymentPageRequestBodyOut;
use Payabli\Core\Json\JsonProperty;
use Payabli\Types\PaymentLinkStatus;

class PatchOutPaymentLinkRequest extends JsonSerializableType
{
    /**
     * @var ?PaymentPageRequestBodyOut $billPageData Updated payment link page configuration.
     */
    #[JsonProperty('billPageData')]
    public ?PaymentPageRequestBodyOut $billPageData;

    /**
     * New expiration date for the payment link, in `YYYY-MM-DD` format. It must be after today (UTC), or the request fails with `Expiration date must be in the future.` The link expires at the start of that day, so a vendor can use it through the day before.
     *
     * Sending a new date for an expired link reactivates it to `Active`. Reactivation fails if the bill already has another active payment link. If you leave this field out, the expiration date doesn't change.
     *
     * @var ?string $expirationDate
     */
    #[JsonProperty('expirationDate')]
    public ?string $expirationDate;

    /**
     * @var ?value-of<PaymentLinkStatus> $status Updated status for the payment link.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   billPageData?: ?PaymentPageRequestBodyOut,
     *   expirationDate?: ?string,
     *   status?: ?value-of<PaymentLinkStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->billPageData = $values['billPageData'] ?? null;
        $this->expirationDate = $values['expirationDate'] ?? null;
        $this->status = $values['status'] ?? null;
    }
}
