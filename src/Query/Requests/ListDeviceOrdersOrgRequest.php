<?php

namespace Payabli\Query\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Types\ExportFormat;

class ListDeviceOrdersOrgRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<ExportFormat> $exportFormat Export format for file downloads. When specified, returns data as a file instead of JSON.
     */
    public ?string $exportFormat;

    /**
     * @var ?int $fromRecord The number of records to skip before starting to collect the result set.
     */
    public ?int $fromRecord;

    /**
     * @var ?int $limitRecord Max number of records to return for the query. Use `0` or negative value to return all records.
     */
    public ?int $limitRecord;

    /**
     * Collection of field names, conditions, and values used to filter
     * the query.
     *
     * <Info>
     *   **You must remove `parameters=` from the request before you send it, otherwise Payabli will ignore the filters.**
     *
     *   Because of a technical limitation, you can't make a request that includes filters from the API console on this page. The response won't be filtered. Instead, copy the request, remove `parameters=` and run the request in a different client, for example:
     *
     *   --url https://api-sandbox.payabli.com/api/Query/deviceOrders/org/900123?parameters=status(in)=Paid|Dispatched&limitRecord=20
     *
     *   should become:
     *
     *   --url https://api-sandbox.payabli.com/api/Query/deviceOrders/org/900123?status(in)=Paid|Dispatched&limitRecord=20
     * </Info>
     *
     * See [Filters and Conditions
     * Reference](/developers/developer-guides/pay-ops-reporting-engine-overview#filters-and-conditions-reference)
     * for more information.
     *
     * **Accepted field names:**
     *
     * - `status` (eq, ne, ct, nct, in, nin)
     *
     * - `paymentStatus` (eq, ne, ct, nct, in, nin)
     *
     * - `orderNumber` (eq, ne, ct, nct, in, nin)
     *
     * - `organizationId` (eq, ne, gt, ge, lt, le, in, nin)
     *
     * - `paypointId` (eq, ne, gt, ge, lt, le, in, nin)
     *
     * - `organizationName` (eq, ne, ct, nct, in, nin)
     *
     * - `paypointName` (eq, ne, ct, nct, in, nin)
     *
     * - `entryName` (eq, ne, ct, nct, in, nin)
     *
     * - `trackingNumber` (eq, ne, ct, nct, in, nin)
     *
     * - `orderDate` (gt, ge, lt, le, eq, ne)
     *
     * - `deliveredAt` (gt, ge, lt, le, eq, ne)
     *
     * - `total` (eq, ne, gt, ge, lt, le, in, nin)
     *
     * **Accepted comparison operators:**
     *
     * - `eq` or empty => equal
     *
     * - `gt` => greater than
     *
     * - `ge` => greater or equal
     *
     * - `lt` => less than
     *
     * - `le` => less or equal
     *
     * - `ne` => not equal
     *
     * - `ct` => contains
     *
     * - `nct` => not contains
     *
     * - `in` => inside array
     *
     * - `nin` => not inside array
     *
     * @var ?array<string, ?string> $parameters
     */
    public ?array $parameters;

    /**
     * @var ?string $sortBy The field name to use for sorting results. Use `desc(field_name)` to sort descending by `field_name`, and use `asc(field_name)` to sort ascending by `field_name`. Defaults to `desc(orderDate)`, newest orders first.
     */
    public ?string $sortBy;

    /**
     * @param array{
     *   exportFormat?: ?value-of<ExportFormat>,
     *   fromRecord?: ?int,
     *   limitRecord?: ?int,
     *   parameters?: ?array<string, ?string>,
     *   sortBy?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->exportFormat = $values['exportFormat'] ?? null;
        $this->fromRecord = $values['fromRecord'] ?? null;
        $this->limitRecord = $values['limitRecord'] ?? null;
        $this->parameters = $values['parameters'] ?? null;
        $this->sortBy = $values['sortBy'] ?? null;
    }
}
