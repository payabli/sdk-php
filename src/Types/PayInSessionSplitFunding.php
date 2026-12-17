<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * One allocation of the payment's funds.
 */
class PayInSessionSplitFunding extends JsonSerializableType
{
    /**
     * @var ?string $recipientEntryPoint The entrypoint of the paypoint that receives this allocation.
     */
    #[JsonProperty('recipientEntryPoint')]
    public ?string $recipientEntryPoint;

    /**
     * @var ?string $accountId The identifier of the account that receives this allocation.
     */
    #[JsonProperty('accountId')]
    public ?string $accountId;

    /**
     * @var ?string $description A description of the allocation.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?float $amount The allocation amount. Must be greater than 0.
     */
    #[JsonProperty('amount')]
    public ?float $amount;

    /**
     * @param array{
     *   recipientEntryPoint?: ?string,
     *   accountId?: ?string,
     *   description?: ?string,
     *   amount?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->recipientEntryPoint = $values['recipientEntryPoint'] ?? null;
        $this->accountId = $values['accountId'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->amount = $values['amount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
