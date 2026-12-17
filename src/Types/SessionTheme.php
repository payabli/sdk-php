<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * The visual theme applied to every component in the session.
 */
class SessionTheme extends JsonSerializableType
{
    /**
     * @var ?bool $inherit Whether the session inherits your organization's default theme. Defaults to `true`.
     */
    #[JsonProperty('inherit')]
    public ?bool $inherit;

    /**
     * @var ?string $id The identifier of a specific theme to use. If you leave it out, the session uses the default or inherited theme.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @param array{
     *   inherit?: ?bool,
     *   id?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->inherit = $values['inherit'] ?? null;
        $this->id = $values['id'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
