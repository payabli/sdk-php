<?php

namespace Payabli\Paypoints;

use Psr\Http\Client\ClientInterface;
use Payabli\Core\Client\RawClient;
use Payabli\Core\RoutingAuthProvider;
use Payabli\Paypoints\Requests\ListPaypointsPaypointsRequest;
use Payabli\Types\ListPaypointsEnvelope;
use Payabli\Exceptions\PayabliException;
use Payabli\Exceptions\PayabliApiException;
use Payabli\Core\Json\JsonApiRequest;
use Payabli\Environments;
use Payabli\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Payabli\Types\CreatePaypointWithBusinessReference;
use Payabli\Types\CreatePaypointWithInlineBusiness;
use Payabli\Types\CreatePaypointAllFields;
use Payabli\Types\PaypointCreatedEnvelope;
use Payabli\Core\Json\JsonSerializer;
use Payabli\Core\Types\Union;
use Payabli\Types\PaypointDetailEnvelope;
use Payabli\Paypoints\Requests\UpdatePaypointRequest;
use Payabli\Types\PaypointUpdatedEnvelope;
use Payabli\Types\PaypointAddressSetEnvelope;
use Payabli\Paypoints\Requests\ReplacePaypointAddressesRequest;

class PaypointsClient
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @var ?RoutingAuthProvider $routingAuthProvider @phpstan-ignore-next-line Property is read in endpoint methods and passed to subclients
     */
    private ?RoutingAuthProvider $routingAuthProvider;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     * @param ?RoutingAuthProvider $routingAuthProvider
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
        ?RoutingAuthProvider $routingAuthProvider = null,
    ) {
        $this->client = $client;
        $this->routingAuthProvider = $routingAuthProvider;
        $this->options = $options ?? [];
    }

    /**
     * Lists paypoints with optional filtering and pagination.
     *
     * Example:
     * ```php
     * $client->paypoints->listPaypoints(
     *     new ListPaypointsPaypointsRequest([
     *         'limit' => 1,
     *         'page' => 1,
     *     ]),
     * );
     * ```
     *
     * @param ListPaypointsPaypointsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListPaypointsEnvelope
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function listPaypoints(ListPaypointsPaypointsRequest $request = new ListPaypointsPaypointsRequest(), ?array $options = null): ?ListPaypointsEnvelope
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        $query = [];
        if ($request->businessReference != null) {
            $query['businessReference'] = $request->businessReference;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        if ($request->search != null) {
            $query['search'] = $request->search;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "v2/paypoints",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ListPaypointsEnvelope::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new PayabliException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new PayabliException(message: $e->getMessage(), previous: $e);
        }
        throw new PayabliApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Creates a paypoint. New paypoints start in `pending`. Provide exactly
     * one of `businessReference` (an existing business) or `business` (to
     * create the business inline).
     *
     * To give the location its own addresses, such as the `physical`
     * address where it operates, send `addresses`. A location without its
     * own `physical` address uses the business's legal address.
     *
     * Example:
     * ```php
     * $client->paypoints->createPaypoint(
     *     new CreatePaypointWithBusinessReference([
     *         'paypointType' => 'merchant',
     *         'doingBusinessAs' => 'Rose Gardens',
     *         'description' => 'Boutique flower shop',
     *         'website' => 'https://example.com',
     *         'customerServicePhone' => '3055551212',
     *         'customerServiceEmail' => 'support@example.com',
     *         'timezone' => 'America/New_York',
     *         'businessReference' => '019fed1a-3d6e-75d3-a81e-cba3874b0a55',
     *     ]),
     * );
     * ```
     *
     * @param (
     *    CreatePaypointWithBusinessReference
     *   |CreatePaypointWithInlineBusiness
     *   |CreatePaypointAllFields
     * ) $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PaypointCreatedEnvelope
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function createPaypoint(CreatePaypointWithBusinessReference|CreatePaypointWithInlineBusiness|CreatePaypointAllFields $request, ?array $options = null): ?PaypointCreatedEnvelope
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "v2/paypoints",
                    method: HttpMethod::POST,
                    body: JsonSerializer::serializeUnion($request, new Union(CreatePaypointWithBusinessReference::class, CreatePaypointWithInlineBusiness::class, CreatePaypointAllFields::class)),
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PaypointCreatedEnvelope::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new PayabliException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new PayabliException(message: $e->getMessage(), previous: $e);
        }
        throw new PayabliApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Retrieves a paypoint by reference.
     *
     * Example:
     * ```php
     * $client->paypoints->getPaypoint(
     *     '019ff064-c690-7679-a73e-688418aadc7c',
     * );
     * ```
     *
     * @param string $paypointReference The paypoint reference.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PaypointDetailEnvelope
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getPaypoint(string $paypointReference, ?array $options = null): ?PaypointDetailEnvelope
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "v2/paypoints/{$paypointReference}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PaypointDetailEnvelope::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new PayabliException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new PayabliException(message: $e->getMessage(), previous: $e);
        }
        throw new PayabliApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Applies a partial update to a paypoint. Send only the fields you want to change.
     *
     * Example:
     * ```php
     * $client->paypoints->updatePaypoint(
     *     '019ff064-c690-7679-a73e-688418aadc7c',
     *     new UpdatePaypointRequest([
     *         'description' => 'Updated description',
     *     ]),
     * );
     * ```
     *
     * @param string $paypointReference The paypoint reference.
     * @param UpdatePaypointRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PaypointUpdatedEnvelope
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function updatePaypoint(string $paypointReference, UpdatePaypointRequest $request = new UpdatePaypointRequest(), ?array $options = null): ?PaypointUpdatedEnvelope
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "v2/paypoints/{$paypointReference}",
                    method: HttpMethod::PATCH,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PaypointUpdatedEnvelope::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new PayabliException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new PayabliException(message: $e->getMessage(), previous: $e);
        }
        throw new PayabliApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Returns a location's own addresses and the address Payabli uses for
     * the location. `locationAddress` is the location's own complete
     * `physical` address, or else the business's complete legal address.
     * `locationSource` says which one it is.
     *
     * Example:
     * ```php
     * $client->paypoints->getPaypointAddresses(
     *     '019ff3a8-2c41-7b0e-9d52-6e1f0c84a7b3',
     * );
     * ```
     *
     * @param string $paypointReference The paypoint reference.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PaypointAddressSetEnvelope
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getPaypointAddresses(string $paypointReference, ?array $options = null): ?PaypointAddressSetEnvelope
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "v2/paypoints/{$paypointReference}/addresses",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PaypointAddressSetEnvelope::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new PayabliException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new PayabliException(message: $e->getMessage(), previous: $e);
        }
        throw new PayabliApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Replaces all of a location's own addresses with the `addresses` you
     * send. Send an empty array to remove them all. Sending the same set
     * again changes nothing.
     *
     * A location can have from 0 to 5 addresses, with at most one of each
     * type, and each address must be complete. A location can't have a
     * `legal` address, because the legal address belongs to the business.
     *
     * Changing the location's `physical` address changes the address
     * Payabli uses for the location, including on printed checks and for
     * payouts. If the location's business is deactivated, the request
     * returns `409`.
     *
     * Example:
     * ```php
     * $client->paypoints->replacePaypointAddresses(
     *     '019ff3a8-2c41-7b0e-9d52-6e1f0c84a7b3',
     *     new ReplacePaypointAddressesRequest([
     *         'addresses' => [
     *             new PaypointAddressRequest([
     *                 'type' => PaypointAddressType::Physical->value,
     *                 'location' => BusinessAddressLocation::Retail->value,
     *                 'addressLine1' => '88 Greenwich St',
     *                 'cityLocality' => 'New York',
     *                 'stateProvince' => 'NY',
     *                 'postalCode' => '10006',
     *                 'country' => 'US',
     *             ]),
     *             new PaypointAddressRequest([
     *                 'type' => PaypointAddressType::Mailing->value,
     *                 'addressLine1' => 'PO Box 1234',
     *                 'cityLocality' => 'New York',
     *                 'stateProvince' => 'NY',
     *                 'postalCode' => '10008',
     *                 'country' => 'US',
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $paypointReference The paypoint reference.
     * @param ReplacePaypointAddressesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PaypointAddressSetEnvelope
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function replacePaypointAddresses(string $paypointReference, ReplacePaypointAddressesRequest $request, ?array $options = null): ?PaypointAddressSetEnvelope
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "v2/paypoints/{$paypointReference}/addresses",
                    method: HttpMethod::PUT,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PaypointAddressSetEnvelope::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new PayabliException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new PayabliException(message: $e->getMessage(), previous: $e);
        }
        throw new PayabliApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Removes all of a location's own addresses. The location then uses the
     * business's legal address. If the location's business is deactivated,
     * the request returns `409`.
     *
     * Example:
     * ```php
     * $client->paypoints->deletePaypointAddresses(
     *     '019ff3a8-2c41-7b0e-9d52-6e1f0c84a7b3',
     * );
     * ```
     *
     * @param string $paypointReference The paypoint reference.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PaypointAddressSetEnvelope
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function deletePaypointAddresses(string $paypointReference, ?array $options = null): ?PaypointAddressSetEnvelope
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "v2/paypoints/{$paypointReference}/addresses",
                    method: HttpMethod::DELETE,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PaypointAddressSetEnvelope::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new PayabliException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new PayabliException(message: $e->getMessage(), previous: $e);
        }
        throw new PayabliApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
