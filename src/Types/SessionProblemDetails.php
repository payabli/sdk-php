<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Problem details for a request that failed authentication or authorization, following RFC 7807.
 */
class SessionProblemDetails extends JsonSerializableType
{
    /**
     * @var ?string $type A URI identifying the problem type.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $title A short, human-readable summary of the problem.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?int $status The HTTP status code.
     */
    #[JsonProperty('status')]
    public ?int $status;

    /**
     * @var ?string $detail A human-readable explanation specific to this occurrence of the problem.
     */
    #[JsonProperty('detail')]
    public ?string $detail;

    /**
     * @var ?string $instance A URI identifying the specific occurrence of the problem.
     */
    #[JsonProperty('instance')]
    public ?string $instance;

    /**
     * @param array{
     *   type?: ?string,
     *   title?: ?string,
     *   status?: ?int,
     *   detail?: ?string,
     *   instance?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->detail = $values['detail'] ?? null;
        $this->instance = $values['instance'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
