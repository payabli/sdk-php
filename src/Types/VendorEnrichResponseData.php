<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * Enrichment result details.
 */
class VendorEnrichResponseData extends JsonSerializableType
{
    /**
     * @var ?string $enrichmentId Unique identifier for this enrichment run. Format: `enrich-{vendorId}-{8-char hex}`.
     */
    #[JsonProperty('enrichmentId')]
    public ?string $enrichmentId;

    /**
     * @var ?string $status Final enrichment status. Values are `completed` (vendor is payout-ready), `completed_from_network` (vendor was already enriched in the Payabli vendor network, no AI processing needed; with `overwriteExistingData`, the requested stages ran but none succeeded, so the response uses the network data), or `insufficient` (all stages ran but the vendor still lacks sufficient payment data).
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?array<string> $stagesTriggered Stages that ran successfully. A stage is only listed here if it returned a successful response. Failed stages are excluded.
     */
    #[JsonProperty('stagesTriggered'), ArrayType(['string'])]
    public ?array $stagesTriggered;

    /**
     * @var ?bool $vendorPayoutReady `true` if the vendor now has sufficient payment data to process a payout (ACH, card email, or check remit address).
     */
    #[JsonProperty('vendorPayoutReady')]
    public ?bool $vendorPayoutReady;

    /**
     * @var ?VendorEnrichmentData $enrichmentData Raw extraction results from the enrichment stages that ran.
     */
    #[JsonProperty('enrichmentData')]
    public ?VendorEnrichmentData $enrichmentData;

    /**
     * Vendor fields that this run wrote to the vendor record. Possible values are `Address1`, `Address2`, `City`, `State`, `Zip`, `Country`, `Phone`, and `Email`. A field written by any stage of the run appears only here, not in `fieldsSkipped`.
     *
     * `null` when the run didn't apply data: when `applyEnrichmentData` is `false`, or when `status` is `completed_from_network`.
     *
     * @var ?array<string> $fieldsUpdated
     */
    #[JsonProperty('fieldsUpdated'), ArrayType(['string'])]
    public ?array $fieldsUpdated;

    /**
     * Vendor fields where enrichment found a different value but didn't write it. This happens when the field already had a value and `overwriteExistingData` was `false`, when the enriched address was incomplete, or when the invoice scan in the same run wrote the field. Uses the same values as `fieldsUpdated`.
     *
     * An enriched value that matches the value on file appears in neither list. Matching ignores case and surrounding spaces, and phone numbers match when their digits match. `null` in the same cases as `fieldsUpdated`.
     *
     * @var ?array<string> $fieldsSkipped
     */
    #[JsonProperty('fieldsSkipped'), ArrayType(['string'])]
    public ?array $fieldsSkipped;

    /**
     * @param array{
     *   enrichmentId?: ?string,
     *   status?: ?string,
     *   stagesTriggered?: ?array<string>,
     *   vendorPayoutReady?: ?bool,
     *   enrichmentData?: ?VendorEnrichmentData,
     *   fieldsUpdated?: ?array<string>,
     *   fieldsSkipped?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->enrichmentId = $values['enrichmentId'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->stagesTriggered = $values['stagesTriggered'] ?? null;
        $this->vendorPayoutReady = $values['vendorPayoutReady'] ?? null;
        $this->enrichmentData = $values['enrichmentData'] ?? null;
        $this->fieldsUpdated = $values['fieldsUpdated'] ?? null;
        $this->fieldsSkipped = $values['fieldsSkipped'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
