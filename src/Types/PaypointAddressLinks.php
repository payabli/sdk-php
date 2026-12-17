<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Hypermedia links for a location's addresses.
 */
class PaypointAddressLinks extends JsonSerializableType
{
    /**
     * @var ?string $self Relative path to the location's addresses.
     */
    #[JsonProperty('self')]
    public ?string $self;

    /**
     * @var ?string $paypoint Relative path to the paypoint.
     */
    #[JsonProperty('paypoint')]
    public ?string $paypoint;

    /**
     * @param array{
     *   self?: ?string,
     *   paypoint?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->self = $values['self'] ?? null;
        $this->paypoint = $values['paypoint'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
