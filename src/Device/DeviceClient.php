<?php

namespace Payabli\Device;

use Psr\Http\Client\ClientInterface;
use Payabli\Core\Client\RawClient;
use Payabli\Core\RoutingAuthProvider;
use Payabli\Types\DeviceChallengeResponse;
use Payabli\Exceptions\PayabliException;
use Payabli\Exceptions\PayabliApiException;
use Payabli\Core\Json\JsonApiRequest;
use Payabli\Environments;
use Payabli\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Payabli\Device\Requests\DeviceStatusRequest;
use Payabli\Types\DeviceLifecycleResponse;

class DeviceClient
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
     * Generates a one-time, 6-digit verification code for activating a
     * semi-integrated card-present device in a paypoint. This endpoint is
     * for AXIUM devices only. After calling this endpoint, an operator
     * enters the returned code on the device's terminal, along with a
     * device name, to register the device to the paypoint resolved from
     * `{entry}`.
     *
     * A code expires 5 minutes after it's issued. A paypoint can have several
     * codes active at once — for example, when activating a batch of devices —
     * and a code binds to whichever device enters it first.
     *
     * Authenticate with an OAuth2 bearer token that has the `device_registry` scope.
     *
     * Example:
     * ```php
     * $client->device->challenge(
     *     '8cfec329267',
     * );
     * ```
     *
     * @param string $entry The paypoint's entrypoint identifier. [Learn more](/developers/api-reference/api-overview#entrypoint-vs-entry)
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceChallengeResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function challenge(string $entry, ?array $options = null): ?DeviceChallengeResponse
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
                    path: "Device/challenge/{$entry}",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return DeviceChallengeResponse::fromJson($json);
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
     * Deactivates or activates a semi-integrated or standalone device that
     * Payabli manages, such as an AXIUM device. Set `deviceStatus` to `0` to
     * deactivate the device, or to `1` to activate it again.
     *
     * A deactivated device keeps its registration and history, but it refuses
     * new sales and authorizations with error `E7070`. You can deactivate a
     * device that's `Active` or `Pending`, and activate a device that's
     * `Inactive`. Any other change returns `409`.
     *
     * To remove a device from its paypoint for good, unregister it instead.
     * See [Manage AXIUM devices](/guides/pay-in-developer-devices-axium-manage).
     *
     * Requires one of the `device_operation`, `device_update`, or
     * `pos_create` permissions.
     *
     * Example:
     * ```php
     * $client->device->updateStatus(
     *     '8cfec329267',
     *     '499585-389fj484-3jcj8hj3',
     *     new DeviceStatusRequest([
     *         'deviceStatus' => 0,
     *     ]),
     * );
     * ```
     *
     * @param string $entry The paypoint's entrypoint identifier. [Learn more](/developers/api-reference/api-overview#entrypoint-vs-entry)
     * @param string $deviceId The device's ID.
     * @param DeviceStatusRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceLifecycleResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function updateStatus(string $entry, string $deviceId, DeviceStatusRequest $request, ?array $options = null): ?DeviceLifecycleResponse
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
                    path: "Device/status/{$entry}/{$deviceId}",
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
                return DeviceLifecycleResponse::fromJson($json);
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
     * Starts unregistering a semi-integrated or standalone device that
     * Payabli manages, such as an AXIUM device. You can unregister a device
     * that's `Active` or `Inactive`.
     *
     * Payabli sends the unregister command to the device and moves it to
     * `Unregistering` (`4`). The device can't take payments from this point.
     * When the device next connects and confirms, it moves to `Unregistered`
     * (`5`). If the device will never connect again, for example because it's
     * lost, use
     * [Force unregister a device](/developers/api-reference/device/force-unregister-device)
     * to move it to `Unregistered`.
     *
     * You can't undo an unregistration. To use the device again, register it
     * with a new activation code. Payabli adds it as a new device with a new
     * `deviceId`.
     *
     * Sending this request for a device that's already `Unregistering` or
     * `Unregistered` changes nothing and returns `200` with the device's
     * current status.
     *
     * Requires one of the `device_delete` or `pos_delete` permissions.
     *
     * Example:
     * ```php
     * $client->device->unregister(
     *     '8cfec329267',
     *     '499585-389fj484-3jcj8hj3',
     * );
     * ```
     *
     * @param string $entry The paypoint's entrypoint identifier. [Learn more](/developers/api-reference/api-overview#entrypoint-vs-entry)
     * @param string $deviceId The device's ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceLifecycleResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function unregister(string $entry, string $deviceId, ?array $options = null): ?DeviceLifecycleResponse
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
                    path: "Device/unregister/{$entry}/{$deviceId}",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return DeviceLifecycleResponse::fromJson($json);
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
     * Finishes unregistering a device that's stuck in `Unregistering` (`4`)
     * without waiting for the device to confirm. Use it only for a device you
     * no longer have, for example because it's lost. The device moves to
     * `Unregistered` (`5`), and its credentials are revoked right away. The
     * device can't be activated again, the same as after a normal
     * unregistration. To use it again, register it with a new activation
     * code. If you still have the device, keep it connected so it can confirm
     * the unregistration instead.
     *
     * Start the unregistration with
     * [Unregister a device](/developers/api-reference/device/unregister-device)
     * first. A device in any other status returns `409`.
     *
     * Requires one of the `device_delete` or `pos_delete` permissions.
     *
     * Example:
     * ```php
     * $client->device->forceUnregister(
     *     '8cfec329267',
     *     '499585-389fj484-3jcj8hj3',
     * );
     * ```
     *
     * @param string $entry The paypoint's entrypoint identifier. [Learn more](/developers/api-reference/api-overview#entrypoint-vs-entry)
     * @param string $deviceId The device's ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeviceLifecycleResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function forceUnregister(string $entry, string $deviceId, ?array $options = null): ?DeviceLifecycleResponse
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
                    path: "Device/unregister/force/{$entry}/{$deviceId}",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return DeviceLifecycleResponse::fromJson($json);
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
