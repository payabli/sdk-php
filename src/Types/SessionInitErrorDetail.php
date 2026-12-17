<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * A single error that occurred while initializing the session.
 */
class SessionInitErrorDetail extends JsonSerializableType
{
    /**
     * @var ?string $code A machine-readable error code.
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?string $description A human-readable description of the error.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @param array{
     *   code?: ?string,
     *   description?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->code = $values['code'] ?? null;
        $this->description = $values['description'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
