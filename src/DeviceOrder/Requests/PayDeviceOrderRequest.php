<?php

namespace Payabli\DeviceOrder\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

class PayDeviceOrderRequest extends JsonSerializableType
{
    /**
     * The temporary token ID that the embedded component returns in
     * `referenceId`. A temporary token can be used only once, even when the
     * card is declined. After a decline, tokenize the card again and send the
     * new ID.
     *
     * @var string $storedMethodId
     */
    #[JsonProperty('storedMethodId')]
    public string $storedMethodId;

    /**
     * @param array{
     *   storedMethodId: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->storedMethodId = $values['storedMethodId'];
    }
}
