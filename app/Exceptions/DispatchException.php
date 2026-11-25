<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/** Base class for business-rule violations; rendered as HTTP 409/422 by the handler. */
abstract class DispatchException extends RuntimeException
{
    abstract public function httpStatus(): int;
}
