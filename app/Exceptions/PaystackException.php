<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class PaystackException extends RuntimeException
{
    /**
     * @param  bool  $rejected  True only when Paystack answered and refused the
     *                          request. False means the outcome is unknown: the
     *                          request may still have been carried out.
     */
    public function __construct(
        string $message,
        public readonly bool $rejected = false,
        public readonly ?int $httpStatus = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
