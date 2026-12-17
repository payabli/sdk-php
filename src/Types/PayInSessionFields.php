<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * Which payment fields the component shows, for each offered method. Each
 * field is `required` by default. Configure only the methods you offer.
 * Not available for `autopay`.
 */
class PayInSessionFields extends JsonSerializableType
{
    /**
     * @var ?PayInSessionFieldsCard $card The card fields. Applies to `pay`, `auth`, and `tokenize` when `methods` includes `card`.
     */
    #[JsonProperty('card')]
    public ?PayInSessionFieldsCard $card;

    /**
     * @var ?PayInSessionFieldsAch $ach The bank account fields. Applies to `pay` and `tokenize` when `methods` includes `ach`.
     */
    #[JsonProperty('ach')]
    public ?PayInSessionFieldsAch $ach;

    /**
     * @var ?PayInSessionFieldsCheck $check The check fields. Applies to `pay` when `methods` includes `check`.
     */
    #[JsonProperty('check')]
    public ?PayInSessionFieldsCheck $check;

    /**
     * @param array{
     *   card?: ?PayInSessionFieldsCard,
     *   ach?: ?PayInSessionFieldsAch,
     *   check?: ?PayInSessionFieldsCheck,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->card = $values['card'] ?? null;
        $this->ach = $values['ach'] ?? null;
        $this->check = $values['check'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
