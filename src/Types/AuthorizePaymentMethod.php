<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Payment method object for vendor payouts.
 * - `{ method: "managed" }` - Managed payment method
 * - `{ method: "vcard" }` - Virtual card payment method
 * - `{ method: "check" }` - Check payment method
 * - `{ method: "ach", achHolder: "...", achRouting: "...", achAccount: "...", achAccountType: "..." }` - ACH payment method with bank details
 * - `{ method: "ach", storedMethodId: "..." }` - ACH payment method using stored method ID
 * - `{ method: "ach" }` - ACH payment method using the vendor's existing ACH details
 * - `{ method: "wire", achHolder: "...", achRouting: "...", achAccount: "...", achAccountType: "..." }` - Wire transfer payment method (US only, irrevocable)
 * - `{ method: "rtp", achHolder: "...", achRouting: "...", achAccount: "...", achAccountType: "..." }` - Real-Time Payments method (US only, irrevocable)
 */
class AuthorizePaymentMethod extends JsonSerializableType
{
    /**
     * @var string $method Payment method type - "managed", "vcard", "check", "ach", "wire", or "rtp"
     */
    #[JsonProperty('method')]
    public string $method;

    /**
     * @var ?string $achHolder Account holder name for ACH payments. Required when you send a new bank account instead of `storedMethodId`. To pay an account the vendor already has, leave out the bank details. See `storedMethodId`.
     */
    #[JsonProperty('achHolder')]
    public ?string $achHolder;

    /**
     * @var ?string $achRouting Bank routing number for ACH payments. Required when you send a new bank account instead of `storedMethodId`. To pay an account the vendor already has, leave out the bank details. See `storedMethodId`.
     */
    #[JsonProperty('achRouting')]
    public ?string $achRouting;

    /**
     * @var ?string $achAccount Bank account number for ACH payments. Required when you send a new bank account instead of `storedMethodId`. To pay an account the vendor already has, leave out the bank details. See `storedMethodId`.
     */
    #[JsonProperty('achAccount')]
    public ?string $achAccount;

    /**
     * @var ?string $achAccountType Account type for ACH payments ("checking" or "savings"). Required when you send a new bank account instead of `storedMethodId`. To pay an account the vendor already has, leave out the bank details. See `storedMethodId`.
     */
    #[JsonProperty('achAccountType')]
    public ?string $achAccountType;

    /**
     * @var ?string $achCode
     */
    #[JsonProperty('achCode')]
    public ?string $achCode;

    /**
     * @var ?value-of<AchHolderType> $achHolderType
     */
    #[JsonProperty('achHolderType')]
    public ?string $achHolderType;

    /**
     * @var ?string $storedMethodId ID of the stored ACH payment method. Only applicable when method is `ach`. Use this to pay a specific saved ACH method instead of providing bank details directly. If you leave out both `storedMethodId` and bank details, Payabli uses the vendor's existing ACH details: bank details still in the vendor's `billingData`, then the vendor's default stored method, then the ACH method stored last. The payout fails with `3731` only when the vendor has no ACH method.
     */
    #[JsonProperty('storedMethodId')]
    public ?string $storedMethodId;

    /**
     * @var ?string $initiator
     */
    #[JsonProperty('initiator')]
    public ?string $initiator;

    /**
     * @var ?string $storedMethodUsageType
     */
    #[JsonProperty('storedMethodUsageType')]
    public ?string $storedMethodUsageType;

    /**
     * @param array{
     *   method: string,
     *   achHolder?: ?string,
     *   achRouting?: ?string,
     *   achAccount?: ?string,
     *   achAccountType?: ?string,
     *   achCode?: ?string,
     *   achHolderType?: ?value-of<AchHolderType>,
     *   storedMethodId?: ?string,
     *   initiator?: ?string,
     *   storedMethodUsageType?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->method = $values['method'];
        $this->achHolder = $values['achHolder'] ?? null;
        $this->achRouting = $values['achRouting'] ?? null;
        $this->achAccount = $values['achAccount'] ?? null;
        $this->achAccountType = $values['achAccountType'] ?? null;
        $this->achCode = $values['achCode'] ?? null;
        $this->achHolderType = $values['achHolderType'] ?? null;
        $this->storedMethodId = $values['storedMethodId'] ?? null;
        $this->initiator = $values['initiator'] ?? null;
        $this->storedMethodUsageType = $values['storedMethodUsageType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
