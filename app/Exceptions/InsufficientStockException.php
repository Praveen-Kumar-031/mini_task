<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    /**
     * @param  array<int, array{product_id: int, product_name: string, requested: int, available: int}>  $shortages
     */
    public function __construct(
        public readonly array $shortages,
        string $message = 'Insufficient stock for one or more products.',
    ) {
        parent::__construct($message);
    }
}
