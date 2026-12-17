<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * A file attached to the invoice. Provide the file as a URL in `furl` or as base64 content in `fContent`.
 */
class PayInSessionInvoiceAttachment extends JsonSerializableType
{
    /**
     * @var ?string $ftype The file type, such as `pdf`.
     */
    #[JsonProperty('ftype')]
    public ?string $ftype;

    /**
     * @var ?string $filename The file name.
     */
    #[JsonProperty('filename')]
    public ?string $filename;

    /**
     * @var ?string $fileDescriptor A description of the file.
     */
    #[JsonProperty('fileDescriptor')]
    public ?string $fileDescriptor;

    /**
     * @var ?string $furl A URL where the file can be downloaded.
     */
    #[JsonProperty('furl')]
    public ?string $furl;

    /**
     * @var ?string $fContent The file's content, base64-encoded. Up to about 1.5 MB per file.
     */
    #[JsonProperty('fContent')]
    public ?string $fContent;

    /**
     * @param array{
     *   ftype?: ?string,
     *   filename?: ?string,
     *   fileDescriptor?: ?string,
     *   furl?: ?string,
     *   fContent?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->ftype = $values['ftype'] ?? null;
        $this->filename = $values['filename'] ?? null;
        $this->fileDescriptor = $values['fileDescriptor'] ?? null;
        $this->furl = $values['furl'] ?? null;
        $this->fContent = $values['fContent'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
