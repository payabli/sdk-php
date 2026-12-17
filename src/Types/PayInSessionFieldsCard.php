<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * The card fields. Applies to `pay`, `auth`, and `tokenize` when `methods` includes `card`.
 */
class PayInSessionFieldsCard extends JsonSerializableType
{
    /**
     * @var ?value-of<PayInSessionFieldRequirement> $holderName
     */
    #[JsonProperty('holderName')]
    public ?string $holderName;

    /**
     * @var ?value-of<PayInSessionFieldRequirement> $cvv
     */
    #[JsonProperty('cvv')]
    public ?string $cvv;

    /**
     * @var ?value-of<PayInSessionFieldRequirement> $postalCode
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @param array{
     *   holderName?: ?value-of<PayInSessionFieldRequirement>,
     *   cvv?: ?value-of<PayInSessionFieldRequirement>,
     *   postalCode?: ?value-of<PayInSessionFieldRequirement>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->holderName = $values['holderName'] ?? null;
        $this->cvv = $values['cvv'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
