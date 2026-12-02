<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * Response body for queries about device orders.
 */
class QueryDeviceOrderResponse extends JsonSerializableType
{
    /**
     * @var QuerySummary $summary
     */
    #[JsonProperty('Summary')]
    public QuerySummary $summary;

    /**
     * @var array<DeviceOrderQueryRecord> $records
     */
    #[JsonProperty('Records'), ArrayType([DeviceOrderQueryRecord::class])]
    public array $records;

    /**
     * @param array{
     *   summary: QuerySummary,
     *   records: array<DeviceOrderQueryRecord>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->summary = $values['summary'];
        $this->records = $values['records'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
