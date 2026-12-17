<?php

namespace Payabli\PaymentLink\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Types\PaymentPageRequestBodyOut;

class PayLinkDataBill extends JsonSerializableType
{
    /**
     * @var ?bool $amountFixed Indicates whether customer can modify the payment amount. A value of `true` means the amount isn't modifiable, a value `false` means the payor can modify the amount to pay.
     */
    public ?bool $amountFixed;

    /**
     * @var ?string $mail2 List of recipient email addresses. When there is more than one, separate them by a semicolon (;).
     */
    public ?string $mail2;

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
     * @var ?string $idempotencyKey _Optional but recommended_ A unique ID that you can include to prevent duplicating objects or transactions in the case that a request is sent more than once. This key isn't generated in Payabli, you must generate it yourself. This key persists for 2 minutes. After 2 minutes, you can reuse the key if needed.
     */
    public ?string $idempotencyKey;

    /**
     * @var PaymentPageRequestBodyOut $body
     */
    public PaymentPageRequestBodyOut $body;

    /**
     * @param array{
     *   body: PaymentPageRequestBodyOut,
     *   amountFixed?: ?bool,
     *   mail2?: ?string,
     *   expirationDate?: ?string,
     *   idempotencyKey?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->amountFixed = $values['amountFixed'] ?? null;
        $this->mail2 = $values['mail2'] ?? null;
        $this->expirationDate = $values['expirationDate'] ?? null;
        $this->idempotencyKey = $values['idempotencyKey'] ?? null;
        $this->body = $values['body'];
    }
}
