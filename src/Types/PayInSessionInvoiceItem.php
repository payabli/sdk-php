<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;

/**
 * One line item on the invoice.
 */
class PayInSessionInvoiceItem extends JsonSerializableType
{
    /**
     * @var ?string $itemProductCode The item's product code.
     */
    #[JsonProperty('itemProductCode')]
    public ?string $itemProductCode;

    /**
     * @var ?string $itemProductName The item's product name.
     */
    #[JsonProperty('itemProductName')]
    public ?string $itemProductName;

    /**
     * @var ?string $itemDescription A description of the item.
     */
    #[JsonProperty('itemDescription')]
    public ?string $itemDescription;

    /**
     * @var ?string $itemCommodityCode The item's commodity code.
     */
    #[JsonProperty('itemCommodityCode')]
    public ?string $itemCommodityCode;

    /**
     * @var ?string $itemUnitOfMeasure The item's unit of measure.
     */
    #[JsonProperty('itemUnitOfMeasure')]
    public ?string $itemUnitOfMeasure;

    /**
     * @var ?float $itemCost The item's unit cost.
     */
    #[JsonProperty('itemCost')]
    public ?float $itemCost;

    /**
     * @var ?int $itemQty The item quantity.
     */
    #[JsonProperty('itemQty')]
    public ?int $itemQty;

    /**
     * @var ?int $itemMode The item mode.
     */
    #[JsonProperty('itemMode')]
    public ?int $itemMode;

    /**
     * @var ?array<string> $itemCategories The item's categories.
     */
    #[JsonProperty('itemCategories'), ArrayType(['string'])]
    public ?array $itemCategories;

    /**
     * @var ?float $itemTotalAmount The line total for the item.
     */
    #[JsonProperty('itemTotalAmount')]
    public ?float $itemTotalAmount;

    /**
     * @var ?float $itemTaxAmount The item's tax amount.
     */
    #[JsonProperty('itemTaxAmount')]
    public ?float $itemTaxAmount;

    /**
     * @var ?float $itemTaxRate The item's tax rate.
     */
    #[JsonProperty('itemTaxRate')]
    public ?float $itemTaxRate;

    /**
     * @param array{
     *   itemProductCode?: ?string,
     *   itemProductName?: ?string,
     *   itemDescription?: ?string,
     *   itemCommodityCode?: ?string,
     *   itemUnitOfMeasure?: ?string,
     *   itemCost?: ?float,
     *   itemQty?: ?int,
     *   itemMode?: ?int,
     *   itemCategories?: ?array<string>,
     *   itemTotalAmount?: ?float,
     *   itemTaxAmount?: ?float,
     *   itemTaxRate?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->itemProductCode = $values['itemProductCode'] ?? null;
        $this->itemProductName = $values['itemProductName'] ?? null;
        $this->itemDescription = $values['itemDescription'] ?? null;
        $this->itemCommodityCode = $values['itemCommodityCode'] ?? null;
        $this->itemUnitOfMeasure = $values['itemUnitOfMeasure'] ?? null;
        $this->itemCost = $values['itemCost'] ?? null;
        $this->itemQty = $values['itemQty'] ?? null;
        $this->itemMode = $values['itemMode'] ?? null;
        $this->itemCategories = $values['itemCategories'] ?? null;
        $this->itemTotalAmount = $values['itemTotalAmount'] ?? null;
        $this->itemTaxAmount = $values['itemTaxAmount'] ?? null;
        $this->itemTaxRate = $values['itemTaxRate'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
