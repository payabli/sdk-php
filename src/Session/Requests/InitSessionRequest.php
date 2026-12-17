<?php

namespace Payabli\Session\Requests;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Types\SessionComponent;
use Payabli\Core\Json\JsonProperty;
use Payabli\Core\Types\ArrayType;
use Payabli\Types\SessionTheme;

class InitSessionRequest extends JsonSerializableType
{
    /**
     * The embedded components to initialize in this session. A session
     * can hold up to 20 components.
     *
     * @var array<SessionComponent> $components
     */
    #[JsonProperty('components'), ArrayType([SessionComponent::class])]
    public array $components;

    /**
     * @var string $entryPoint
     */
    #[JsonProperty('entryPoint')]
    public string $entryPoint;

    /**
     * The origins of the pages that can embed this session's components,
     * such as `https://checkout.example.com`. The components don't render
     * on any other origin.
     *
     * Each origin is a scheme and host, with an optional port and no path,
     * query, or wildcard. Use `https`. For local development, plain `http`
     * works only with a host on your own machine, such as
     * `http://localhost:5173`. List up to 10 origins.
     *
     * @var array<string> $allowedParentOrigins
     */
    #[JsonProperty('allowedParentOrigins'), ArrayType(['string'])]
    public array $allowedParentOrigins;

    /**
     * @var ?SessionTheme $theme
     */
    #[JsonProperty('theme')]
    public ?SessionTheme $theme;

    /**
     * @var ?array<string, string> $metadata Arbitrary key-value data to associate with the session.
     */
    #[JsonProperty('metadata'), ArrayType(['string' => 'string'])]
    public ?array $metadata;

    /**
     * @param array{
     *   components: array<SessionComponent>,
     *   entryPoint: string,
     *   allowedParentOrigins: array<string>,
     *   theme?: ?SessionTheme,
     *   metadata?: ?array<string, string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->components = $values['components'];
        $this->entryPoint = $values['entryPoint'];
        $this->allowedParentOrigins = $values['allowedParentOrigins'];
        $this->theme = $values['theme'] ?? null;
        $this->metadata = $values['metadata'] ?? null;
    }
}
