<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * The check fields. Applies to `pay` when `methods` includes `check`.
 */
class PayInSessionFieldsCheck extends JsonSerializableType
{
    /**
     * @var ?value-of<PayInSessionFieldRequirement> $holderName
     */
    #[JsonProperty('holderName')]
    public ?string $holderName;

    /**
     * @param array{
     *   holderName?: ?value-of<PayInSessionFieldRequirement>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->holderName = $values['holderName'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
