<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * One embedded component to initialize and its configuration.
 */
class SessionComponent extends JsonSerializableType
{
    /**
     * A name for this component within the session. It defaults to
     * `type`, and it's required when the session has more than one
     * component. Keys must be unique within the session. Use 1 to 64
     * characters: a lowercase letter, then lowercase letters, digits,
     * hyphens, or underscores.
     *
     * @var ?string $key
     */
    #[JsonProperty('key')]
    public ?string $key;

    /**
     * @var value-of<SessionComponentType> $type The component type to render.
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var PayInSessionConfig $config The component's configuration. The shape depends on the `type` field in the same object.
     */
    #[JsonProperty('config')]
    public PayInSessionConfig $config;

    /**
     * @param array{
     *   type: value-of<SessionComponentType>,
     *   config: PayInSessionConfig,
     *   key?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->key = $values['key'] ?? null;
        $this->type = $values['type'];
        $this->config = $values['config'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
