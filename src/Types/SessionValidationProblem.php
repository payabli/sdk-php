<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * Problem details for a request body that couldn't be read, such as one
 * with an unknown field or a value of the wrong type. Follows RFC 9110.
 */
class SessionValidationProblem extends JsonSerializableType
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
     * The validation errors, keyed by the path of the field that caused
     * them. Each value lists the messages for that field.
     *
     * @var ?array<string, array<string>> $errors
     */
    #[JsonProperty('errors'), ArrayType(['string' => ['string']])]
    public ?array $errors;

    /**
     * @var ?string $traceId An identifier for the request, for troubleshooting.
     */
    #[JsonProperty('traceId')]
    public ?string $traceId;

    /**
     * @param array{
     *   type?: ?string,
     *   title?: ?string,
     *   status?: ?int,
     *   errors?: ?array<string, array<string>>,
     *   traceId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->errors = $values['errors'] ?? null;
        $this->traceId = $values['traceId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
