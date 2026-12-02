<?php

namespace Payabli\DeviceOrder;

use Psr\Http\Client\ClientInterface;
use Payabli\Core\Client\RawClient;
use Payabli\Core\RoutingAuthProvider;
use Payabli\Types\DeviceOrderEnabledResponse;
use Payabli\Exceptions\PayabliException;
use Payabli\Exceptions\PayabliApiException;
use Payabli\Core\Json\JsonApiRequest;
use Payabli\Environments;
use Payabli\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Payabli\Types\DeviceOrderCatalogResponse;
use Payabli\Types\DeviceOrderRecipientsResponse;
use Payabli\DeviceOrder\Requests\SubmitDeviceOrderRequest;
use Payabli\Types\DeviceOrderResponse;
use Payabli\DeviceOrder\Requests\PayDeviceOrderRequest;
use Payabli\DeviceOrder\Requests\CancelDeviceOrderRequest;

class DeviceOrderClient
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
     * Checks whether device ordering is enabled for an organization or
     * paypoint. Call this first, and hide device ordering from your users
     * when `enabled` is `false`.
     *
     * This endpoint always returns `200`. If you aren't authorized for the
     * entry, it returns `false`, so you can't use it to check whether an
     * entry exists.
     *
     * This endpoint requires one of the `deviceorder_read` or `pos_read` permissions.
     *
     * Example:
     * ```php
     * $client->deviceOrder->getDeviceOrderingEnabled(
     *     '8cfec329267',
     * );
     * ```
     *
     * @param string $entry The entity's entrypoint identifier. [Learn more](/developers/api-reference/api-overview#entrypoint-vs-entry)
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceOrderEnabledResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getDeviceOrderingEnabled(string $entry, ?array $options = null): ?DeviceOrderEnabledResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "DeviceOrder/enabled/{$entry}",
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
                return DeviceOrderEnabledResponse::fromJson($json);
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
     * Returns the devices you can order, the available payment options, the
     * shipping carriers Payabli uses, and the URL of the terms the buyer must
     * accept before you submit an order.
     *
     * This endpoint requires the `deviceorder_read` permission.
     *
     * Example:
     * ```php
     * $client->deviceOrder->getDeviceOrderCatalog();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceOrderCatalogResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getDeviceOrderCatalog(?array $options = null): ?DeviceOrderCatalogResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "DeviceOrder/catalog",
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
                return DeviceOrderCatalogResponse::fromJson($json);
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
     * Returns the organizations and paypoints you can order devices for.
     * Partners see their own organizations and everything beneath them.
     *
     * This endpoint requires the `deviceorder_read` permission.
     *
     * Example:
     * ```php
     * $client->deviceOrder->getDeviceOrderRecipients();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceOrderRecipientsResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getDeviceOrderRecipients(?array $options = null): ?DeviceOrderRecipientsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "DeviceOrder/recipients",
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
                return DeviceOrderRecipientsResponse::fromJson($json);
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
     * Places a device order. Payabli prices every line from the device
     * catalog, so the request carries no amounts and no card data.
     *
     * After you place the order, its `payment.paymentStatus` is `Pending`.
     * Collect the card with the embedded component and pay for the order
     * with `POST /DeviceOrder/{orderNumber}/pay`.
     *
     * This endpoint requires an `Idempotency-Key` header. If you send the
     * same key again, Payabli returns the original order instead of creating
     * a new one.
     *
     * This endpoint requires the `deviceorder_create` permission.
     *
     * Example:
     * ```php
     * $client->deviceOrder->submitDeviceOrder(
     *     new SubmitDeviceOrderRequest([
     *         'idempotencyKey' => 'a3f1c9e2-order-2026-10-16',
     *         'entryName' => '8cfec329267',
     *         'lines' => [
     *             new DeviceOrderLine([
     *                 'deviceProfileId' => 67,
     *                 'quantity' => 1,
     *             ]),
     *         ],
     *         'billTo' => new DeviceOrderAddress([
     *             'line1' => '123 Main St',
     *             'city' => 'Austin',
     *             'state' => 'TX',
     *             'zip' => '78701',
     *             'country' => 'US',
     *         ]),
     *         'shipTo' => new DeviceOrderAddress([
     *             'line1' => '123 Main St',
     *             'city' => 'Austin',
     *             'state' => 'TX',
     *             'zip' => '78701',
     *             'country' => 'US',
     *         ]),
     *         'contactName' => 'Jordan Smith',
     *         'contactEmail' => 'jordan.smith@example.com',
     *         'contactPhone' => '5555550100',
     *         'paymentOption' => DeviceOrderPaymentOption::PayNow->value,
     *         'termsAccepted' => true,
     *         'payInline' => true,
     *     ]),
     * );
     * ```
     *
     * @param SubmitDeviceOrderRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceOrderResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function submitDeviceOrder(SubmitDeviceOrderRequest $request, ?array $options = null): ?DeviceOrderResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        $headers = [];
        $headers['Idempotency-Key'] = $request->idempotencyKey;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "DeviceOrder",
                    method: HttpMethod::POST,
                    headers: $headers,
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
                return DeviceOrderResponse::fromJson($json);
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
     * Returns a device order, including its lines, payment details,
     * shipment tracking, and history.
     *
     * Every order response includes `allowedNextStates`, the statuses you can
     * move the order to from its current status. Use it to decide what to
     * show your users, instead of building the order lifecycle into your code.
     *
     * This endpoint requires the `deviceorder_read` permission.
     *
     * Example:
     * ```php
     * $client->deviceOrder->getDeviceOrder(
     *     'DO-000035',
     * );
     * ```
     *
     * @param string $orderNumber The order number.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceOrderResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getDeviceOrder(string $orderNumber, ?array $options = null): ?DeviceOrderResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "DeviceOrder/{$orderNumber}",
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
                return DeviceOrderResponse::fromJson($json);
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
     * Pays a `PayNow` order by card. First, load the embedded component with
     * your own public token and `temporaryToken: true` to collect the card.
     * Then send the temporary token ID it returns as `storedMethodId`. This
     * endpoint accepts cards only.
     *
     * A temporary token can be used only once, even when the card is
     * declined. If the card is declined, this endpoint returns `402` and the
     * order isn't affected. Tokenize the card again and call this endpoint
     * with the new ID. Don't place the order again.
     *
     * This endpoint requires the `deviceorder_create` permission.
     *
     * Example:
     * ```php
     * $client->deviceOrder->payDeviceOrder(
     *     'DO-000035',
     *     new PayDeviceOrderRequest([
     *         'storedMethodId' => '5084e643-a817-438c-adce-aed156326aae-854468',
     *     ]),
     * );
     * ```
     *
     * @param string $orderNumber The order number.
     * @param PayDeviceOrderRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceOrderResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function payDeviceOrder(string $orderNumber, PayDeviceOrderRequest $request, ?array $options = null): ?DeviceOrderResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "DeviceOrder/{$orderNumber}/pay",
                    method: HttpMethod::POST,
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
                return DeviceOrderResponse::fromJson($json);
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
     * Cancels a device order that's still `Placed`, meaning it isn't paid
     * yet. For any other status, this endpoint returns `409`.
     *
     * To cancel an order that's already paid, contact Payabli. Payabli
     * reverses the charge before it cancels a paid order. If Payabli can't
     * reverse the charge, the order stays `Paid`.
     *
     * This endpoint requires the `deviceorder_update` permission.
     *
     * Example:
     * ```php
     * $client->deviceOrder->cancelDeviceOrder(
     *     'DO-000036',
     *     new CancelDeviceOrderRequest([
     *         'reason' => 'Ordered the wrong device',
     *     ]),
     * );
     * ```
     *
     * @param string $orderNumber The order number.
     * @param CancelDeviceOrderRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceOrderResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function cancelDeviceOrder(string $orderNumber, CancelDeviceOrderRequest $request = new CancelDeviceOrderRequest(), ?array $options = null): ?DeviceOrderResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "DeviceOrder/{$orderNumber}/cancel",
                    method: HttpMethod::POST,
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
                return DeviceOrderResponse::fromJson($json);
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
