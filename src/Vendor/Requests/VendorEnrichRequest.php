<?php

namespace Payabli\Vendor\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;
use Payabli\Types\FileContent;

class VendorEnrichRequest extends JsonSerializableType
{
    /**
     * @var int $vendorId ID of the vendor to enrich. Must be active and belong to the given entrypoint.
     */
    #[JsonProperty('vendorId')]
    public int $vendorId;

    /**
     * @var ?array<string> $scope Enrichment stages to run. Valid values are `invoice_scan` and `web_search`. Stages run in order: invoice scan first, then web search. If the vendor becomes payout-ready after invoice scan, web search is skipped.
     */
    #[JsonProperty('scope'), ArrayType(['string'])]
    public ?array $scope;

    /**
     * When `true` (the default), extracted data is automatically written to the vendor record. By default, only empty fields are populated. To replace existing values, set `overwriteExistingData` to `true`. When `false`, the vendor record isn't modified. In both cases, `enrichmentData` in the response contains the extracted results. Use `false` for UI flows where users review and confirm changes before applying them with the update vendor endpoint.
     *
     * Enrichment never writes the vendor's remit fields (`remitAddress1`, `remitAddress2`, `remitCity`, `remitState`, `remitZip`, `remitCountry`, and `RemitEmail`). Use the update vendor endpoint to set them.
     *
     * @var ?bool $applyEnrichmentData
     */
    #[JsonProperty('applyEnrichmentData')]
    public ?bool $applyEnrichmentData;

    /**
     * When `true` and `applyEnrichmentData` is `true`, enriched values replace the vendor's existing general address, phone, and email. When `false` (the default), enrichment only fills empty fields. Ignored when `applyEnrichmentData` is `false`.
     *
     * When `true`:
     * - The address is replaced as a whole, and only when the enriched address is complete (street, city, state, and ZIP code). `Address1`, `City`, `State`, `Zip`, and `Country` are replaced together, and `Address2` is cleared. If the enriched address has no country, the existing country is cleared. An incomplete enriched address only fills empty fields.
     * - When `scope` includes both `invoice_scan` and `web_search`, web search doesn't overwrite a field that the invoice scan wrote in the same request. If the invoice scan wrote any address field, web search doesn't change the address.
     * - The requested stages run even if the vendor matches an enriched vendor in the Payabli vendor network, and they're billed like any other request. If none of the stages succeeds, the response returns the network data with `status` set to `completed_from_network`.
     *
     * @var ?bool $overwriteExistingData
     */
    #[JsonProperty('overwriteExistingData')]
    public ?bool $overwriteExistingData;

    /**
     * @var ?bool $scheduleCallIfNeeded When `true`, Payabli schedules an AI outreach call to the vendor if the enrichment stages return insufficient payment acceptance info. The call collects the vendor's preferred payment method and contact email. This is the third enrichment stage and is opt-in at the org level. See the schedule outreach call endpoint for behavior and requirements.
     */
    #[JsonProperty('scheduleCallIfNeeded')]
    public ?bool $scheduleCallIfNeeded;

    /**
     * @var ?FileContent $invoiceFile PDF invoice file, Base64-encoded. Required when `scope` includes `invoice_scan`.
     */
    #[JsonProperty('invoiceFile')]
    public ?FileContent $invoiceFile;

    /**
     * @var ?int $billId Bill ID to associate with this enrichment request.
     */
    #[JsonProperty('billId')]
    public ?int $billId;

    /**
     * @var ?string $fallbackMethod Payment method to apply if enrichment can't find payment details. Values are `check`, `ach`, or `card`.
     */
    #[JsonProperty('fallbackMethod')]
    public ?string $fallbackMethod;

    /**
     * @param array{
     *   vendorId: int,
     *   scope?: ?array<string>,
     *   applyEnrichmentData?: ?bool,
     *   overwriteExistingData?: ?bool,
     *   scheduleCallIfNeeded?: ?bool,
     *   invoiceFile?: ?FileContent,
     *   billId?: ?int,
     *   fallbackMethod?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->vendorId = $values['vendorId'];
        $this->scope = $values['scope'] ?? null;
        $this->applyEnrichmentData = $values['applyEnrichmentData'] ?? null;
        $this->overwriteExistingData = $values['overwriteExistingData'] ?? null;
        $this->scheduleCallIfNeeded = $values['scheduleCallIfNeeded'] ?? null;
        $this->invoiceFile = $values['invoiceFile'] ?? null;
        $this->billId = $values['billId'] ?? null;
        $this->fallbackMethod = $values['fallbackMethod'] ?? null;
    }
}
