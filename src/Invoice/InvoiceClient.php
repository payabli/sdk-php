<?php

namespace Payabli\Invoice;

use Psr\Http\Client\ClientInterface;
use Payabli\Core\Client\RawClient;
use Payabli\Core\RoutingAuthProvider;
use Payabli\Invoice\Requests\AddInvoiceRequest;
use Payabli\Types\InvoiceResponseWithoutData;
use Payabli\Exceptions\PayabliException;
use Payabli\Exceptions\PayabliApiException;
use Payabli\Core\Json\JsonApiRequest;
use Payabli\Environments;
use Payabli\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Payabli\Invoice\Requests\GetAttachedFileFromInvoiceRequest;
use Payabli\Types\FileContent;
use Payabli\Types\GetInvoiceRecord;
use Payabli\Invoice\Requests\EditInvoiceRequest;
use Payabli\Types\InvoiceNumberResponse;
use Payabli\Invoice\Requests\ListInvoicesRequest;
use Payabli\Types\QueryInvoiceResponse;
use Payabli\Invoice\Requests\ListInvoicesOrgRequest;
use Payabli\Invoice\Requests\SendInvoiceRequest;
use Payabli\Types\SendInvoiceResponse;
use Payabli\Core\Json\JsonDecoder;

class InvoiceClient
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
     * Creates an invoice in an entrypoint.
     *
     * Example:
     * ```php
     * $client->invoice->addInvoice(
     *     '8cfec329267',
     *     new AddInvoiceRequest([
     *         'body' => new InvoiceDataRequest([
     *             'customerData' => new PayorDataRequest([
     *                 'customerNumber' => 'C-90010',
     *                 'firstName' => 'Tamara',
     *                 'lastName' => 'Bagratoni',
     *             ]),
     *             'invoiceData' => new BillData([
     *                 'discount' => 10,
     *                 'frequency' => Frequency::OneTime->value,
     *                 'invoiceAmount' => 1082.37,
     *                 'invoiceDate' => new DateTime('2025-10-19'),
     *                 'invoiceNumber' => 'INV-2345',
     *                 'invoiceStatus' => 1,
     *                 'invoiceType' => 0,
     *                 'items' => [
     *                     new BillItem([
     *                         'itemCost' => 100,
     *                         'itemDescription' => 'Consultation for Georgian tours',
     *                         'itemMode' => 2,
     *                         'itemProductName' => 'Adventure Consult',
     *                         'itemQty' => 2,
     *                         'itemTotalAmount' => 200,
     *                     ]),
     *                     new BillItem([
     *                         'itemCost' => 882.37,
     *                         'itemDescription' => 'Deposit for trip planning',
     *                         'itemMode' => 2,
     *                         'itemProductName' => 'Deposit ',
     *                         'itemQty' => 1,
     *                         'itemTotalAmount' => 882.37,
     *                     ]),
     *                 ],
     *             ]),
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $entry The paypoint's entrypoint identifier. [Learn more](/developers/api-reference/api-overview#entrypoint-vs-entry)
     * @param AddInvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InvoiceResponseWithoutData
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function addInvoice(string $entry, AddInvoiceRequest $request, ?array $options = null): ?InvoiceResponseWithoutData
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        $query = [];
        if ($request->forceCustomerCreation != null) {
            $query['forceCustomerCreation'] = $request->forceCustomerCreation;
        }
        $headers = [];
        if ($request->idempotencyKey != null) {
            $headers['idempotencyKey'] = $request->idempotencyKey;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "Invoice/{$entry}",
                    method: HttpMethod::POST,
                    headers: $headers,
                    query: $query,
                    body: $request->body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return InvoiceResponseWithoutData::fromJson($json);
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
     * Retrieves a file attached to an invoice. A public API token or a temporary token gets HTTP `403 Forbidden` with no file. See [API tokens](/developers/api-tokens#personal-data-and-public-or-temporary-tokens).
     *
     * Example:
     * ```php
     * $client->invoice->getAttachedFileFromInvoice(
     *     1,
     *     'filename',
     *     new GetAttachedFileFromInvoiceRequest([]),
     * );
     * ```
     *
     * @param int $idInvoice Invoice ID
     * The filename in Payabli. Get this from the `zipName` field
     * in the `DocumentsRef.filelist` array returned by
     * `/api/Invoice/{idInvoice}`. Example: `0_Bill.pdf`.
     *
     * @param string $filename
     * @param GetAttachedFileFromInvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?FileContent
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getAttachedFileFromInvoice(int $idInvoice, string $filename, GetAttachedFileFromInvoiceRequest $request = new GetAttachedFileFromInvoiceRequest(), ?array $options = null): ?FileContent
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        $query = [];
        if ($request->returnObject != null) {
            $query['returnObject'] = $request->returnObject;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "Invoice/attachedFileFromInvoice/{$idInvoice}/{$filename}",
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
                return FileContent::fromJson($json);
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
     * Deletes a file attached to an invoice.
     *
     * Example:
     * ```php
     * $client->invoice->deleteAttachedFromInvoice(
     *     23548884,
     *     '0_Bill.pdf',
     * );
     * ```
     *
     * @param int $idInvoice Invoice ID
     * The filename in Payabli. Get this from the `zipName` field
     * in the `DocumentsRef.filelist` array returned by
     * `/api/Invoice/{idInvoice}`. Example: `0_Bill.pdf`.
     *
     * @param string $filename
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InvoiceResponseWithoutData
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function deleteAttachedFromInvoice(int $idInvoice, string $filename, ?array $options = null): ?InvoiceResponseWithoutData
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
                    path: "Invoice/attachedFileFromInvoice/{$idInvoice}/{$filename}",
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
                return InvoiceResponseWithoutData::fromJson($json);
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
     * Retrieves a single invoice by ID. With a public API token or a temporary token, personal fields return `null`. See [API tokens](/developers/api-tokens#personal-data-and-public-or-temporary-tokens).
     *
     * Example:
     * ```php
     * $client->invoice->getInvoice(
     *     23548884,
     * );
     * ```
     *
     * @param int $idInvoice Invoice ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetInvoiceRecord
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getInvoice(int $idInvoice, ?array $options = null): ?GetInvoiceRecord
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
                    path: "Invoice/{$idInvoice}",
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
                return GetInvoiceRecord::fromJson($json);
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
     * Updates details for a single invoice in an entrypoint.
     *
     * Example:
     * ```php
     * $client->invoice->editInvoice(
     *     23548884,
     *     new EditInvoiceRequest([
     *         'body' => new InvoiceDataRequest([
     *             'invoiceData' => new BillData([
     *                 'invoiceAmount' => 982.37,
     *                 'invoiceDate' => new DateTime('2025-10-19'),
     *                 'invoiceNumber' => 'INV-2345',
     *                 'items' => [
     *                     new BillItem([
     *                         'itemCost' => 882.37,
     *                         'itemDescription' => 'Deposit for trip planning',
     *                         'itemProductName' => 'Deposit',
     *                         'itemQty' => 1,
     *                     ]),
     *                 ],
     *             ]),
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param int $idInvoice Invoice ID
     * @param EditInvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InvoiceResponseWithoutData
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function editInvoice(int $idInvoice, EditInvoiceRequest $request, ?array $options = null): ?InvoiceResponseWithoutData
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        $query = [];
        if ($request->forceCustomerCreation != null) {
            $query['forceCustomerCreation'] = $request->forceCustomerCreation;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "Invoice/{$idInvoice}",
                    method: HttpMethod::PUT,
                    query: $query,
                    body: $request->body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return InvoiceResponseWithoutData::fromJson($json);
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
     * Deletes a single invoice from an entrypoint.
     *
     * Example:
     * ```php
     * $client->invoice->deleteInvoice(
     *     23548884,
     * );
     * ```
     *
     * @param int $idInvoice Invoice ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InvoiceResponseWithoutData
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function deleteInvoice(int $idInvoice, ?array $options = null): ?InvoiceResponseWithoutData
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
                    path: "Invoice/{$idInvoice}",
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
                return InvoiceResponseWithoutData::fromJson($json);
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
     * Retrieves the next available invoice number for a paypoint.
     *
     * Example:
     * ```php
     * $client->invoice->getInvoiceNumber(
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
     * @return ?InvoiceNumberResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getInvoiceNumber(string $entry, ?array $options = null): ?InvoiceNumberResponse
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
                    path: "Invoice/getNumber/{$entry}",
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
                return InvoiceNumberResponse::fromJson($json);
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
     * Returns a list of invoices for an entrypoint. Use filters to limit results. Include the `exportFormat` query parameter to return the results as a file instead of a JSON response.
     *
     * Example:
     * ```php
     * $client->invoice->listInvoices(
     *     '8cfec329267',
     *     new ListInvoicesRequest([
     *         'fromRecord' => 251,
     *         'limitRecord' => 0,
     *         'sortBy' => 'desc(field_name)',
     *     ]),
     * );
     * ```
     *
     * @param string $entry The paypoint's entrypoint identifier. [Learn more](/developers/api-reference/api-overview#entrypoint-vs-entry)
     * @param ListInvoicesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?QueryInvoiceResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function listInvoices(string $entry, ListInvoicesRequest $request = new ListInvoicesRequest(), ?array $options = null): ?QueryInvoiceResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        $query = [];
        if ($request->exportFormat != null) {
            $query['exportFormat'] = $request->exportFormat;
        }
        if ($request->fromRecord != null) {
            $query['fromRecord'] = $request->fromRecord;
        }
        if ($request->limitRecord != null) {
            $query['limitRecord'] = $request->limitRecord;
        }
        if ($request->parameters != null) {
            $query['parameters'] = $request->parameters;
        }
        if ($request->sortBy != null) {
            $query['sortBy'] = $request->sortBy;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "Query/invoices/{$entry}",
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
                return QueryInvoiceResponse::fromJson($json);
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
     * Returns a list of invoices for an org. Use filters to limit results. Include the `exportFormat` query parameter to return the results as a file instead of a JSON response.
     *
     * Example:
     * ```php
     * $client->invoice->listInvoicesOrg(
     *     900123,
     *     new ListInvoicesOrgRequest([
     *         'fromRecord' => 251,
     *         'limitRecord' => 0,
     *         'sortBy' => 'desc(field_name)',
     *     ]),
     * );
     * ```
     *
     * @param int $orgId The numeric identifier for organization, assigned by Payabli.
     * @param ListInvoicesOrgRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?QueryInvoiceResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function listInvoicesOrg(int $orgId, ListInvoicesOrgRequest $request = new ListInvoicesOrgRequest(), ?array $options = null): ?QueryInvoiceResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        $query = [];
        if ($request->exportFormat != null) {
            $query['exportFormat'] = $request->exportFormat;
        }
        if ($request->fromRecord != null) {
            $query['fromRecord'] = $request->fromRecord;
        }
        if ($request->limitRecord != null) {
            $query['limitRecord'] = $request->limitRecord;
        }
        if ($request->parameters != null) {
            $query['parameters'] = $request->parameters;
        }
        if ($request->sortBy != null) {
            $query['sortBy'] = $request->sortBy;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "Query/invoices/org/{$orgId}",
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
                return QueryInvoiceResponse::fromJson($json);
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
     * Sends an invoice from an entrypoint via email.
     *
     * Requires a token with the `invoices_update` permission. A token
     * without it gets `403 Forbidden` with an empty response body.
     *
     * An invoice can be sent up to 5 times in 24 hours, counted from the
     * first send. Only sends that go out count toward the limit. Further
     * sends return `429 Too Many Requests` until the 24-hour window ends.
     *
     * Example:
     * ```php
     * $client->invoice->sendInvoice(
     *     23548884,
     *     new SendInvoiceRequest([
     *         'attachfile' => true,
     *         'mail2' => 'tamara@example.com',
     *     ]),
     * );
     * ```
     *
     * @param int $idInvoice Invoice ID
     * @param SendInvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SendInvoiceResponse
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function sendInvoice(int $idInvoice, SendInvoiceRequest $request = new SendInvoiceRequest(), ?array $options = null): ?SendInvoiceResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['headers'] = array_merge(
            $this->routingAuthProvider?->getAuthHeaders([['BearerAuth' => []], ['APIKeyAuth' => []]]) ?? [],
            $options['headers'] ?? []
        );
        $query = [];
        if ($request->attachfile != null) {
            $query['attachfile'] = $request->attachfile;
        }
        if ($request->mail2 != null) {
            $query['mail2'] = $request->mail2;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "Invoice/send/{$idInvoice}",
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
                return SendInvoiceResponse::fromJson($json);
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
     * Export a single invoice in PDF format.
     *
     * Example:
     * ```php
     * $client->invoice->getInvoicePdf(
     *     23548884,
     * );
     * ```
     *
     * @param int $idInvoice Invoice ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?array<string, mixed>
     * @throws PayabliException
     * @throws PayabliApiException
     */
    public function getInvoicePdf(int $idInvoice, ?array $options = null): ?array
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
                    path: "Export/invoicePdf/{$idInvoice}",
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
                return JsonDecoder::decodeArray($json, ['string' => 'mixed']); // @phpstan-ignore-line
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
