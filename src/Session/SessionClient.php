<?php

namespace Payabli\Session;

use Psr\Http\Client\ClientInterface;
use Payabli\Core\Client\RawClient;
use Payabli\Core\RoutingAuthProvider;
use Payabli\Session\Requests\InitSessionRequest;
use Payabli\Types\SessionInitResponse;
use Payabli\Exceptions\PayabliException;
use Payabli\Exceptions\PayabliApiException;
use Payabli\Core\Json\JsonApiRequest;
use Payabli\Environments;
use Payabli\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class SessionClient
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
     * Initializes an embedded component session with the specified
     * configuration. Call it from your server right before you show the
     * component, then send the response's `data` object to your page
     * unchanged and pass it to the components SDK. See the
     * [Embedded components overview](/guides/embedded-components-overview)
     * for the full architecture.
     *
     * Example:
     * ```php
     * $client->session->initSession(
     *     '8cfec329267',
     *     new InitSessionRequest([
     *         'components' => [
     *             new SessionComponent([
     *                 'type' => SessionComponentType::Payin->value,
     *                 'config' => new PayInSessionConfig([
     *                     'operation' => PayInSessionConfigOperation::Pay->value,
     *                     'methods' => [
     *                         PayInSessionConfigMethodsItem::Card->value,
     *                         PayInSessionConfigMethodsItem::Ach->value,
     *                     ],
     *                     'paymentDetails' => new PayInSessionPaymentDetails([
     *                         'totalAmount' => 25,
     *                         'currency' => PayInSessionPaymentDetailsCurrency::Usd->value,
     *                     ]),
     *                     'customerData' => new PayInSessionCustomerData([
     *                         'firstName' => 'Jane',
     *                         'lastName' => 'Doe',
     *                         'customerNumber' => 'C-90010',
     *                     ]),
     *                 ]),
     *             ]),
     *         ],
     *         'entryPoint' => '8cfec329267',
     *         'allowedParentOrigins' => [
     *             'https://checkout.example.com',
     *         ],
     *     ]),
     * );
     * ```
     *
     * The entry name of the organization or paypoint that your API
     * credentials belong to. This can differ from `entryPoint` in the
     * request body, which identifies the paypoint that processes the
     * payment.
     *
     * @param string $entry
     * @param InitSessionRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SessionInitResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function initSession(string $entry, InitSessionRequest $request, ?array $options = null): ?SessionInitResponse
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
                    path: "v2/{$entry}/Session/init",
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
                return SessionInitResponse::fromJson($json);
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
