<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Body of a `401` response. Which fields it has depends on why the
 * request failed. A request with no credentials, or with an invalid or
 * expired OAuth access token, gets a `401` with no body.
 */
class UnauthorizedErrorBody extends JsonSerializableType
{
    /**
     * Returned when the API token in the `requestToken` header isn't
     * valid. Always `Unauthorized`.
     *
     * @var ?string $explanation
     */
    #[JsonProperty('explanation')]
    public ?string $explanation;

    /**
     * Returned when the API token in the `requestToken` header isn't
     * valid. Tells you to send a valid API token.
     *
     * @var ?string $todoAction
     */
    #[JsonProperty('todoAction')]
    public ?string $todoAction;

    /**
     * Returned when the API token in the `requestToken` header isn't
     * valid. Always `null`.
     *
     * @var ?string $referenceId
     */
    #[JsonProperty('referenceId')]
    public ?string $referenceId;

    /**
     * Returned when the credentials are valid but the request is outside
     * the token's scope. Always `9001`. See
     * [Access scope](/developers/authentication#access-scope).
     *
     * @var ?int $responseCode
     */
    #[JsonProperty('responseCode')]
    public ?int $responseCode;

    /**
     * @var ?string $pageIdentifier Returned with `responseCode`. Always `null`.
     */
    #[JsonProperty('pageIdentifier')]
    public ?string $pageIdentifier;

    /**
     * @var ?int $roomId Returned with `responseCode`. Always `0`.
     */
    #[JsonProperty('roomId')]
    public ?int $roomId;

    /**
     * @var ?bool $isSuccess Returned with `responseCode`. Always `false`.
     */
    #[JsonProperty('isSuccess')]
    public ?bool $isSuccess;

    /**
     * Returned with `responseCode`, where it's `Error` or an empty string.
     * Some endpoints return only this field, with the value
     * `Invalid Authorization Token`.
     *
     * @var ?string $responseText
     */
    #[JsonProperty('responseText')]
    public ?string $responseText;

    /**
     * @var ?UnauthorizedErrorBodyResponseData $responseData Returned with `responseCode`. Describes the error.
     */
    #[JsonProperty('responseData')]
    public ?UnauthorizedErrorBodyResponseData $responseData;

    /**
     * @param array{
     *   explanation?: ?string,
     *   todoAction?: ?string,
     *   referenceId?: ?string,
     *   responseCode?: ?int,
     *   pageIdentifier?: ?string,
     *   roomId?: ?int,
     *   isSuccess?: ?bool,
     *   responseText?: ?string,
     *   responseData?: ?UnauthorizedErrorBodyResponseData,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->explanation = $values['explanation'] ?? null;
        $this->todoAction = $values['todoAction'] ?? null;
        $this->referenceId = $values['referenceId'] ?? null;
        $this->responseCode = $values['responseCode'] ?? null;
        $this->pageIdentifier = $values['pageIdentifier'] ?? null;
        $this->roomId = $values['roomId'] ?? null;
        $this->isSuccess = $values['isSuccess'] ?? null;
        $this->responseText = $values['responseText'] ?? null;
        $this->responseData = $values['responseData'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
