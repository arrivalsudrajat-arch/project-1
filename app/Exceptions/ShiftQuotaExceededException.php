<?php

namespace App\Exceptions;

use DomainException;

class ShiftQuotaExceededException extends DomainException
{
    /**
     * @param  array<int, string>  $conflicts
     */
    public function __construct(
        string $message,
        public readonly array $conflicts = []
    ) {
        parent::__construct($message);
    }
}
