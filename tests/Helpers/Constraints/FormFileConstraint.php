<?php

declare(strict_types=1);

namespace Gotenberg\Test\Helpers\Constraints;

use GuzzleHttp\Psr7\DiagnosticValue;
use PHPUnit\Framework\Constraint\Constraint;

use function class_exists;
use function is_string;
use function mb_strlen;
use function sprintf;
use function substr_count;

final class FormFileConstraint extends Constraint
{
    public function __construct(
        private readonly string $filename,
        private readonly string $content,
        private readonly string|null $contentType = null,
        private readonly string $fieldName = 'files',
    ) {
    }

    protected function matches(mixed $other): bool
    {
        if (! is_string($other)) {
            return false;
        }

        $needle = 'Content-Disposition: form-data; name="'
            . $this->fieldName
            . '"; filename="'
            . $this->filename
            . '"';

        // guzzlehttp/psr7:^3.0 removed the non-standard Content-Length header from multipart/form-data parts
        if (! class_exists(DiagnosticValue::class)) {
            $needle .= ' Content-Length: ' . mb_strlen($this->content);
        }

        if ($this->contentType !== null) {
            $needle .= ' Content-Type: ' . $this->contentType;
        }

        return substr_count($other, $needle) === 1;
    }

    public function toString(): string
    {
        return sprintf(
            'contains the form file "%s" with content length %d for field "%s" exactly once',
            $this->filename,
            mb_strlen($this->content),
            $this->fieldName,
        );
    }
}
