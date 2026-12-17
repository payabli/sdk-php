<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * Bank account options. Applies to `pay` and `tokenize` when `methods`
 * includes `ach`. Not available for `auth` or `autopay`.
 */
class PayInSessionAch extends JsonSerializableType
{
    /**
     * @var ?array<value-of<PayInSessionAchAllowedAccountTypesItem>> $allowedAccountTypes The bank account types the customer can choose. Defaults to both.
     */
    #[JsonProperty('allowedAccountTypes'), ArrayType(['string'])]
    public ?array $allowedAccountTypes;

    /**
     * @var ?bool $confirmAccountNumber When `true`, the component asks the customer to enter the account number twice. Defaults to `false`.
     */
    #[JsonProperty('confirmAccountNumber')]
    public ?bool $confirmAccountNumber;

    /**
     * @var ?bool $confirmRoutingNumber When `true`, the component asks the customer to enter the routing number twice. Defaults to `false`.
     */
    #[JsonProperty('confirmRoutingNumber')]
    public ?bool $confirmRoutingNumber;

    /**
     * When `true`, validates the bank account before the payment runs.
     * Defaults to `false`. Applies to `pay` only. For `tokenize`, use
     * `tokenization.achValidation`.
     *
     * @var ?bool $validation
     */
    #[JsonProperty('validation')]
    public ?bool $validation;

    /**
     * @var ?bool $sameDay When `true`, requests same-day ACH processing. Defaults to `false`. Applies to `pay` only.
     */
    #[JsonProperty('sameDay')]
    public ?bool $sameDay;

    /**
     * @param array{
     *   allowedAccountTypes?: ?array<value-of<PayInSessionAchAllowedAccountTypesItem>>,
     *   confirmAccountNumber?: ?bool,
     *   confirmRoutingNumber?: ?bool,
     *   validation?: ?bool,
     *   sameDay?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->allowedAccountTypes = $values['allowedAccountTypes'] ?? null;
        $this->confirmAccountNumber = $values['confirmAccountNumber'] ?? null;
        $this->confirmRoutingNumber = $values['confirmRoutingNumber'] ?? null;
        $this->validation = $values['validation'] ?? null;
        $this->sameDay = $values['sameDay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
