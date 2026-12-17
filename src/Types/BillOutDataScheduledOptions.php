<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Options for scheduled bills.
 */
class BillOutDataScheduledOptions extends JsonSerializableType
{
    /**
     * The ID of the stored payment method that the recurring bill's
     * autopay uses. When it's not sent, the autopay uses the vendor's
     * preferred payment method.
     *
     * @var ?string $storedMethodId
     */
    #[JsonProperty('storedMethodId')]
    public ?string $storedMethodId;

    /**
     * @param array{
     *   storedMethodId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->storedMethodId = $values['storedMethodId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
