<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Default values the component pre-selects.
 */
class PayInSessionDefaults extends JsonSerializableType
{
    /**
     * The bank account type the component pre-selects. It must be one of
     * `ach.allowedAccountTypes`. If you leave it out, the component selects
     * the first allowed account type. Not available for `auth` or
     * `autopay`.
     *
     * @var ?value-of<PayInSessionDefaultsAchAccountType> $achAccountType
     */
    #[JsonProperty('achAccountType')]
    public ?string $achAccountType;

    /**
     * @param array{
     *   achAccountType?: ?value-of<PayInSessionDefaultsAchAccountType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->achAccountType = $values['achAccountType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
