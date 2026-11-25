<?php

declare(strict_types=1);

namespace App\Exceptions;

final class ResourceNotFound extends DispatchException
{
    public static function make(string $what, int $id): self
    {
        return new self("{$what} #{$id} not found.");
    }

    public function httpStatus(): int
    {
        return 404;
    }
}
