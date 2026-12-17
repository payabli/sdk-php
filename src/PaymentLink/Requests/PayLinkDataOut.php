<?php

namespace Payabli\PaymentLink\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Types\PaymentPageRequestBodyOut;

class PayLinkDataOut extends JsonSerializableType
{
    /**
     * @var string $entryPoint The entity's entrypoint identifier. [Learn more](/developers/api-reference/api-overview#entrypoint-vs-entry)
     */
    public string $entryPoint;

    /**
     * @var string $vendorNumber The vendor number for the vendor being paid with this payment link.
     */
    public string $vendorNumber;

    /**
     * @var ?string $mail2 List of recipient email addresses. When there is more than one, separate them by a semicolon (;).
     */
    public ?string $mail2;

    /**
     * @var ?string $amountFixed Indicates whether customer can modify the payment amount. A value of `true` means the amount isn't modifiable, a value `false` means the payor can modify the amount to pay.
     */
    public ?string $amountFixed;

    /**
     * The date the payment link expires, in `YYYY-MM-DD` format. It must be
     * after today (UTC), or the request fails with `Expiration date must be
     * in the future.` The link expires at the start of that day, so a vendor can
     * use it through the day before. To keep a link open through a given
     * day, set `expirationDate` to the day after.
     *
     * If you leave it out and Payabli emails the link, Payabli sets the
     * link to expire 30 days after the send. If
     * you leave it out and Payabli never emails the link, the link doesn't
     * expire.
     *
     * @var ?string $expirationDate
     */
    public ?string $expirationDate;

    /**
     * @var PaymentPageRequestBodyOut $body
     */
    public PaymentPageRequestBodyOut $body;

    /**
     * @param array{
     *   entryPoint: string,
     *   vendorNumber: string,
     *   body: PaymentPageRequestBodyOut,
     *   mail2?: ?string,
     *   amountFixed?: ?string,
     *   expirationDate?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->entryPoint = $values['entryPoint'];
        $this->vendorNumber = $values['vendorNumber'];
        $this->mail2 = $values['mail2'] ?? null;
        $this->amountFixed = $values['amountFixed'] ?? null;
        $this->expirationDate = $values['expirationDate'] ?? null;
        $this->body = $values['body'];
    }
}
