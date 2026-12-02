<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * A payment option and whether it's available.
 */
class DeviceOrderCatalogPaymentOption extends JsonSerializableType
{
    /**
     * The payment option, such as `PayNow`. See `paymentOption` on the
     * order request for what each option means.
     *
     * @var string $code
     */
    #[JsonProperty('code')]
    public string $code;

    /**
     * @var bool $enabled When `true`, you can use this payment option.
     */
    #[JsonProperty('enabled')]
    public bool $enabled;

    /**
     * @var bool $comingSoon When `true`, the payment option isn't available yet.
     */
    #[JsonProperty('comingSoon')]
    public bool $comingSoon;

    /**
     * @param array{
     *   code: string,
     *   enabled: bool,
     *   comingSoon: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->code = $values['code'];
        $this->enabled = $values['enabled'];
        $this->comingSoon = $values['comingSoon'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
