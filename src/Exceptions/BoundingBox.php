<?php

declare(strict_types=1);

namespace AppEngine\GeoJson\Exceptions;

use AppEngine\GeoJson\Enums\BoundingBoxExceptionType;
use RuntimeException;
use Throwable;

use function sprintf;

class BoundingBox extends RuntimeException
{
    public function __construct(
        BoundingBoxExceptionType $exceptionType,
        string $context = '',
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct(sprintf($exceptionType->value, $context), $code, $previous);
    }
}
