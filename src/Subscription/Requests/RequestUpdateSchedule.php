<?php

namespace Payabli\Subscription\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Types\BillData;
use Payabli\Core\Json\JsonProperty;
use Payabli\Types\PaymentDetail;
use Payabli\Types\ScheduleDetail;

class RequestUpdateSchedule extends JsonSerializableType
{
    /**
     * @var ?BillData $invoiceData Object describing an invoice linked to the subscription. Replaces the subscription's existing invoice data entirely. Send `null` to remove it, or leave it out to keep the current invoice data. See [Update a subscription](/guides/pay-in-developer-subscriptions-manage#update-a-subscription) for details.
     */
    #[JsonProperty('invoiceData')]
    public ?BillData $invoiceData;

    /**
     * @var ?PaymentDetail $paymentDetails Object describing details of the payment. For Regular subscriptions, skip a payment by setting `totalAmount` to 0; payments pause until you update it to a non-zero value, and `serviceFee` must also be 0 when `totalAmount` is 0. For BalanceDriven subscriptions, any `totalAmount` you send is accepted but ignored at run time. Each run charges the payor's live balance, and a zero balance is skipped.
     */
    #[JsonProperty('paymentDetails')]
    public ?PaymentDetail $paymentDetails;

    /**
     * @var ?ScheduleDetail $scheduleDetails Object describing the schedule for subscription
     */
    #[JsonProperty('scheduleDetails')]
    public ?ScheduleDetail $scheduleDetails;

    /**
     * Send `true` to pause the subscription. No payments are processed while it's paused.
     *
     * Any update that doesn't send `setPause: true` resumes a paused subscription, including an update that only changes the payment method. When you resume a subscription without `scheduleDetails` and its `NextDate` is today or earlier, Payabli moves `NextDate` forward by whole cycles until it's after today (UTC). The skipped cycles aren't charged. Each one reduces `LeftCycles`, and `EndDate` doesn't change. If no cycle is left before `EndDate`, the request fails with `400 Bad Request` and the subscription stays paused. The `responseData.explanation` is `Subscription has no remaining cycles. Send scheduleDetails with a new schedule to resume it.`
     *
     * @var ?bool $setPause
     */
    #[JsonProperty('setPause')]
    public ?bool $setPause;

    /**
     * @param array{
     *   invoiceData?: ?BillData,
     *   paymentDetails?: ?PaymentDetail,
     *   scheduleDetails?: ?ScheduleDetail,
     *   setPause?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->invoiceData = $values['invoiceData'] ?? null;
        $this->paymentDetails = $values['paymentDetails'] ?? null;
        $this->scheduleDetails = $values['scheduleDetails'] ?? null;
        $this->setPause = $values['setPause'] ?? null;
    }
}
