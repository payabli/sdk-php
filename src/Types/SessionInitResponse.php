<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * Response envelope for session initialization.
 */
class SessionInitResponse extends JsonSerializableType
{
    /**
     * @var bool $success Whether the session was initialized successfully.
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @var ?string $message A human-readable message describing the result.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?array<SessionInitErrorDetail> $errors Errors that occurred while initializing the session.
     */
    #[JsonProperty('errors'), ArrayType([SessionInitErrorDetail::class])]
    public ?array $errors;

    /**
     * @var ?array<string, mixed> $data
     */
    #[JsonProperty('data'), ArrayType(['string' => 'mixed'])]
    public ?array $data;

    /**
     * @param array{
     *   success: bool,
     *   message?: ?string,
     *   errors?: ?array<SessionInitErrorDetail>,
     *   data?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->success = $values['success'];
        $this->message = $values['message'] ?? null;
        $this->errors = $values['errors'] ?? null;
        $this->data = $values['data'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
