<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Returned with `responseCode`. Describes the error.
 */
class UnauthorizedErrorBodyResponseData extends JsonSerializableType
{
    /**
     * @var ?string $explanation What went wrong.
     */
    #[JsonProperty('explanation')]
    public ?string $explanation;

    /**
     * @var ?string $todoAction How to fix it.
     */
    #[JsonProperty('todoAction')]
    public ?string $todoAction;

    /**
     * @var ?string $referenceId Always `null`.
     */
    #[JsonProperty('referenceId')]
    public ?string $referenceId;

    /**
     * @param array{
     *   explanation?: ?string,
     *   todoAction?: ?string,
     *   referenceId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->explanation = $values['explanation'] ?? null;
        $this->todoAction = $values['todoAction'] ?? null;
        $this->referenceId = $values['referenceId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
