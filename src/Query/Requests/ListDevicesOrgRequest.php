<?php

namespace Payabli\Query\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Types\ExportFormat;

class ListDevicesOrgRequest extends JsonSerializableType
{
    /**
     * Export format for file downloads. When specified, returns data as a
     * file instead of JSON. An export includes every matching record and
     * ignores `fromRecord`. If more than 30,000 records match, or you send
     * a `limitRecord` above 30,000, the request returns `400`.
     *
     * @var ?value-of<ExportFormat> $exportFormat
     */
    public ?string $exportFormat;

    /**
     * @var ?int $fromRecord The number of records to skip before starting to collect the result set.
     */
    public ?int $fromRecord;

    /**
     * Max number of records to return for the query. Defaults to 20. Use
     * `0` or a negative value to return all matching records. A value that
     * isn't an integer returns `400`.
     *
     * @var ?int $limitRecord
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
     *   --url https://api-sandbox.payabli.com/api/Query/devices/org/900123?parameters=status=1&limitRecord=20
     *
     *   should become:
     *
     *   --url https://api-sandbox.payabli.com/api/Query/devices/org/900123?status=1&limitRecord=20
     * </Info>
     *
     * See [Filters and Conditions
     * Reference](/developers/developer-guides/pay-ops-reporting-engine-overview#filters-and-conditions-reference)
     * for more information.
     *
     * **Accepted field names:**
     *
     *
     * - `deviceId` (eq, ne, ct, nct)
     *
     * - `serialNumber` (eq, ne, ct, nct)
     *
     * - `friendlyName` (eq, ne, ct, nct)
     *
     * - `description` (eq, ne, ct, nct)
     *
     * - `model` (eq, ne, ct, nct)
     *
     * - `make` (eq, ne, ct, nct)
     *
     * - `macAddress` (eq, ne, ct, nct)
     *
     * - `registrationCode` (eq, ne, ct, nct)
     *
     * - `status` (eq, ne, in, nin). Accepts the `deviceStatus` values: `0` (Inactive), `1` (Active), `2` (Pending), `3` (Superseded), `4` (Unregistering), or `5` (Unregistered). You can also send the status name, such as `status=Active`, in any letter case. Use `status=1` to return active devices, which are registered and eligible to process transactions. Active devices can be `online`, `busy`, or `offline`, so check each record's `operationalStatus` for `online` before you send a transaction.
     *
     * - `deviceType` (eq, ne, in, nin). Accepts `0` (`None`), `1` (`SemiIntegrated`), `2` (`Standalone`), or `3` (`Softpos`). You can also send the type name, such as `deviceType=Standalone`.
     *
     * - `deviceOs` (eq, ne, in, nin). Accepts `0` (None), `1` (iOS), or `2` (Android).
     *
     * - `appVersion` (eq, ne, ct, nct)
     *
     * - `osVersion` (eq, ne, ct, nct)
     *
     * - `activationAttempts` (eq, ne, gt, ge, lt, le)
     *
     * - `createdDate` (gt, ge, lt, le, eq, ne)
     *
     * - `updatedDate` (gt, ge, lt, le, eq, ne)
     *
     * - `lastHealthCheck` (gt, ge, lt, le, eq, ne)
     *
     * - `activationExpiry` (gt, ge, lt, le, eq, ne). This filter corresponds to the `activationCodeExpiry` response field.
     *
     * - `paypointId` (eq, ne)
     *
     * - `paypointDba` (eq, ne, ct, nct)
     *
     * - `paypointLegal` (eq, ne, ct, nct)
     *
     * - `paypointEntry` (eq, ne, ct, nct)
     *
     * - `externalPaypointId` (eq, ne, ct, nct)
     *
     * - `parentOrgId` (eq, ne)
     *
     * - `parentOrgName` (eq, ne, ct, nct)
     *
     * - `paypointLogo` (eq, ne, ct, nct)
     *
     * - `parentOrgLogo` (eq, ne, ct, nct)
     *
     * - `transactionCount` (eq, ne, gt, ge, lt, le)
     *
     * - `volumeProcessed` (eq, ne, gt, ge, lt, le)
     *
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
     * The field name to use for sorting results. Use `desc(field_name)` to
     * sort descending by `field_name`, and use `asc(field_name)` to sort
     * ascending by `field_name`. Use a filter field name, such as
     * `createdDate`, not a response field name, such as `createdAt`. The
     * query ignores a field name it doesn't recognize.
     *
     * @var ?string $sortBy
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
